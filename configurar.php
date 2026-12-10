<?php

declare(strict_types=1);
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
chdir(__DIR__);
if (PHP_VERSION_ID < 80200) {
    fwrite(STDERR, "SIGA-AE requiere PHP 8.2 o superior.\n");
    exit(1);
}
if (! extension_loaded('pdo_mysql')) {
    fwrite(STDERR, "Debe estar habilitada la extension pdo_mysql.\n");
    exit(1);
}
require __DIR__.'/vendor/autoload.php';
function value(string $key, string $label, string $default): string
{
    $env = getenv('SIGA_SETUP_'.$key);
    if ($env !== false) {
        return $env;
    }
    echo $label.' ['.$default.']: ';
    $line = fgets(STDIN);
    if ($line === false) {
        throw new RuntimeException('No se recibio la configuracion.');
    }
    $line = trim($line);

    return $line === '' ? $default : $line;
}
function quoteEnv(string $v): string
{
    return '"'.str_replace(['\\', '"', '$', "\r", "\n"], ['\\\\', '\\"', '\\$', '', ''], $v).'"';
}
function runArtisan(array $args): void
{
    $parts = array_merge([PHP_BINARY, __DIR__.'/artisan'], $args);
    $proc = proc_open($parts, [0 => STDIN, 1 => STDOUT, 2 => STDERR], $pipes, __DIR__);
    if (! is_resource($proc) || proc_close($proc) !== 0) {
        throw new RuntimeException('No se pudo completar la configuracion de la aplicacion.');
    }
}
try {
    $fresh = false;
    if (! is_file(__DIR__.'/.env')) {
        echo "SIGA-AE - Base de datos MySQL / MariaDB\n";
        $host = value('HOST', 'Servidor', '127.0.0.1');
        $port = value('PORT', 'Puerto', '3306');
        $user = value('USER', 'Usuario', 'root');
        $password = getenv('SIGA_SETUP_PASSWORD');
        if ($password === false) {
            echo 'Contrasena (Enter si esta vacia): ';
            if (PHP_OS_FAMILY === 'Windows') {
                $cmd = ['powershell.exe', '-NoProfile', '-Command', '$s=Read-Host -AsSecureString; $p=[Runtime.InteropServices.Marshal]::SecureStringToBSTR($s); try {[Console]::Write([Runtime.InteropServices.Marshal]::PtrToStringBSTR($p))} finally {[Runtime.InteropServices.Marshal]::ZeroFreeBSTR($p)}'];
                $process = proc_open($cmd, [0 => STDIN, 1 => ['pipe', 'w'], 2 => STDERR], $pipes);
                if (! is_resource($process)) {
                    throw new RuntimeException('No se pudo leer la contrasena.');
                }
                $password = stream_get_contents($pipes[1]);
                fclose($pipes[1]);
                if (proc_close($process) !== 0) {
                    throw new RuntimeException('No se recibio la contrasena.');
                }
            } else {
                $password = rtrim((string) fgets(STDIN), "\r\n");
            }
            echo "\n";
        }
        $database = value('DATABASE', 'Base de datos', 'siga_ae_presentacion');
        if (! ctype_digit($port) || (int) $port < 1 || (int) $port > 65535 || ! preg_match('/^[A-Za-z0-9_]{1,64}$/', $database)) {
            throw new RuntimeException('Puerto o nombre de base de datos no valido.');
        }
        $pdo = new PDO('mysql:host='.$host.';port='.$port.';charset=utf8mb4', $user, $password, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        $q = $pdo->prepare('SELECT SCHEMA_NAME FROM information_schema.SCHEMATA WHERE SCHEMA_NAME=?');
        $q->execute([$database]);
        if (! $q->fetchColumn()) {
            $pdo->exec('CREATE DATABASE `'.$database.'` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
        }
        $q = $pdo->prepare('SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA=?');
        $q->execute([$database]);
        $tables = $q->fetchAll(PDO::FETCH_COLUMN);
        $fresh = count($tables) === 0;
        if (! $fresh && count(array_intersect(['course_offerings', 'attendance_records', 'evaluations', 'migrations'], $tables)) !== 4) {
            throw new RuntimeException('La base elegida contiene otras tablas. Seleccione una base vacia para SIGA-AE.');
        }
        $env = file_get_contents(__DIR__.'/.env.example');
        foreach (['APP_KEY' => 'base64:'.base64_encode(random_bytes(32)), 'APP_URL' => 'http://127.0.0.1:8000', 'DB_CONNECTION' => 'mysql', 'DB_HOST' => $host, 'DB_PORT' => $port, 'DB_DATABASE' => $database, 'DB_USERNAME' => $user, 'DB_PASSWORD' => $password] as $key => $v) {
            $env = preg_replace_callback('/^'.preg_quote($key, '/').'=.*/m', fn () => $key.'='.quoteEnv($v), $env);
        }
        if (file_put_contents(__DIR__.'/.env', $env) === false) {
            throw new RuntimeException('No se pudo guardar la configuracion local.');
        }
    } else {
        $vars = Dotenv\Dotenv::parse(file_get_contents(__DIR__.'/.env'));
        if (($vars['DB_CONNECTION'] ?? 'mysql') !== 'mysql') {
            throw new RuntimeException('Esta presentacion utiliza MySQL o MariaDB.');
        }
        $database = $vars['DB_DATABASE'] ?? '';
        $pdo = new PDO('mysql:host='.($vars['DB_HOST'] ?? '127.0.0.1').';port='.($vars['DB_PORT'] ?? '3306').';dbname='.$database.';charset=utf8mb4', $vars['DB_USERNAME'] ?? 'root', $vars['DB_PASSWORD'] ?? '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        $q = $pdo->prepare('SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=?');
        $q->execute([$database]);
        $fresh = (int) $q->fetchColumn() === 0;
    }
    runArtisan(['config:clear', '--no-interaction']);
    runArtisan(['view:clear', '--no-interaction']);
    runArtisan(['migrate', '--force', '--no-interaction']);
    if ($fresh) {
        runArtisan(['db:seed', '--force', '--no-interaction']);
    }
    echo "SIGA-AE preparado.\n";
} catch (PDOException $e) {
    fwrite(STDERR, "No se pudo conectar a MySQL/MariaDB. Compruebe que este iniciado y que los datos de acceso sean correctos.\n");
    exit(1);
} catch (Throwable $e) {
    fwrite(STDERR,$e->getMessage()."\n");
    exit(1);
}
