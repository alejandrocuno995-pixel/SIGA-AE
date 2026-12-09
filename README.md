# SIGA-AE

Sistema Integrado Web para el Control de Asistencia y Registro de Evaluaciones Académicas del IESTP Pedro P. Díaz, Arequipa.

Repositorio de trabajo de los cuatro grupos de EFSRT IV, turno nocturno. Aquí reunimos el código, las interfaces y la documentación para integrar una sola aplicación.

## Distribución del trabajo

| Grupo | Módulos asignados | Rama de trabajo |
| --- | --- | --- |
| Grupo 1 | Módulo 2 Configuración académica y matrícula | `grupo-1/modulo-2` |
| Grupo 2 | Módulo 1 Seguridad y acceso; módulo 5 Reportes académicos | `grupo-2/modulos-1-y-5` |
| Grupo 3 | Módulo 3 Asistencia | `grupo-3/modulo-3` |
| Grupo 4 | Módulo 4 Evaluaciones | `grupo-4/modulo-4` |

La rama `main` contiene la versión integrada. Cada grupo trabaja en su rama y presenta sus cambios mediante un pull request hacia `main`.

## Estado de la integración (9 de diciembre de 2026)

Se integraron la configuración académica y matrícula de Raúl, la creación de evaluaciones del avance actualizado de Jhonathan y los criterios y la matriz de calificaciones de Jack. Las notas alimentan el mismo cálculo usado por actas, boletas y consultas del estudiante.

Se incorporó también la entrega nueva de Johan (grupo 3), commits `b7c3a2b` y `86d5228`: navegación, estilos y pantallas de asistencia. Se conectaron los formularios y consultas a los registros reales de la aplicación, reemplazando los datos y mensajes de ejemplo. Los cuatro grupos están reunidos en esta versión.

- Evaluaciones con capacidades, indicadores, porcentajes decimales, recuperación y cálculo en vivo.
- Matrículas con retiro que conserva notas y asistencia, y protección contra cambios que transfieran el historial a otro estudiante.
- Actas y boletas PDF, incluida la boleta de todos los cursos del período, y asistencia en Excel y CSV.
- Matrícula masiva, justificaciones con motivo y documento por docente o administrador, y marcado de todos presentes.
- Apertura y cierre del registro de notas por curso y fechas; consulta del historial académico propio por período y curso.
- Pruebas automáticas en SQLite y MySQL 8 desde GitHub Actions; registro local en [verificación del sistema](docs/VERIFICACION_SISTEMA.md).
- Seguimiento de requisitos y pendientes: [cumplimiento del plan](docs/CUMPLIMIENTO_PLAN.md).

## Base de la aplicación

La base es el avance de programación compartido por Jhonathan: Laravel 12, PHP 8.2 o superior y vistas Blade. Su configuración original usaba SQLite; ahora `.env.example` propone MySQL. Ya incluye pantallas y flujos de los distintos módulos; cada grupo debe revisar su parte y completar o ajustar lo necesario. No hace falta volver a crear el proyecto.

Los estilos se sirven como CSS propio; no se necesita compilar con npm. La configuración recomendada usa PHP 8.2 o superior, Composer y la conexión MySQL, conforme al plan. XAMPP proporciona PHP y MariaDB, compatible con esa conexión. Apache es opcional cuando se utiliza `php artisan serve`. Laravel 12 es la versión real del avance integrado; el cronograma menciona 10/11 como referencia.

## Ejecutar por primera vez en Windows

1. Iniciar **MySQL** desde el panel de XAMPP.
2. Crear una base vacía llamada `siga_ae` desde phpMyAdmin o el cliente MySQL: `CREATE DATABASE siga_ae CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;`.
3. Abrir PowerShell o la terminal de Visual Studio Code. Si `php` no se reconoce, agregar `C:\xampp82\php` o `C:\xampp\php` al PATH.
4. Clonar e instalar:

```powershell
git clone https://github.com/alejandrocuno995-pixel/SIGA-AE.git
cd SIGA-AE
composer install
Copy-Item .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Antes de migrar, revisar en `.env` el puerto, usuario y contraseña de MySQL de esa computadora. Abrir http://127.0.0.1:8000. En las siguientes ejecuciones iniciar MySQL y ejecutar `iniciar.bat` o `php artisan serve`. Si se usa otra carpeta de clonación, ajustar el comando `cd`.

Las migraciones y los datos de demostración se generan en la computadora de cada integrante. El archivo `.env` y la base SQLite local no se suben al repositorio.

### Cuentas de demostración

Estas cuentas pertenecen a los datos de prueba del proyecto:

| Perfil | Usuario | Contraseña |
| --- | --- | --- |
| Administrador | `admin` | `admin123` |
| Docente | `ctorres` | `docente123` |
| Estudiante | `2026002` | `estudiante123` |

## Actualizar una instalación existente

Primero guardar los cambios locales y hacer una copia de seguridad de la base de datos. En la rama integrada:

```powershell
git switch main
git pull --ff-only origin main
composer install
php artisan migrate
php artisan optimize:clear
php artisan serve
```

La actualización usa migraciones adicionales. No se debe recrear ni sembrar una base que ya contiene información real.

## Cómo participar

1. Pedir al responsable del repositorio una invitación usando el nombre de usuario de GitHub y aceptarla.
2. Clonar el repositorio y seguir la instalación anterior.
3. Leer [la guía para subir avances](CONTRIBUTING.md) y cambiar a la rama del grupo.
4. Subir los archivos modificados y abrir un pull request hacia `main`.
5. Integrar después de revisar el cambio y comprobar que las pruebas pasan.

## Organización de archivos

| Carpeta | Contenido |
| --- | --- |
| `app/Http/Controllers` | Controladores de administración, docentes, estudiantes y reportes |
| `app/Models` | Modelos compartidos |
| `app/Services` | Cálculos y reglas académicas |
| `resources/views` | Interfaces en Blade |
| `public` | Estilos, scripts e imágenes de la aplicación |
| `routes/web.php` | Rutas de la aplicación |
| `database/migrations` | Cambios de estructura de la base de datos |
| `database/seeders` | Datos de demostración |
| `tests` | Pruebas del sistema |
| `docs/grupos` | Alcance y registro de avances de cada grupo |
| `docs/interfaces` | Diseños de referencia |

## Documentación del equipo

- [Guía para subir cambios](CONTRIBUTING.md)
- [Criterios de integración](docs/INTEGRACION.md)
- [Grupo 1](docs/grupos/grupo-1/README.md)
- [Grupo 2](docs/grupos/grupo-2/README.md)
- [Grupo 3](docs/grupos/grupo-3/README.md)
- [Grupo 4](docs/grupos/grupo-4/README.md)
- [Guía original de la aplicación](docs/GUIA_APLICACION.md)

## Comprobar cambios

```powershell
php artisan test
```

Las pruebas usan una base SQLite en memoria, separada de los datos de trabajo. GitHub Actions también ejecuta las pruebas al subir cambios o abrir un pull request.

## SQLite para desarrollo opcional

Después de copiar `.env.example`, cambiar `DB_CONNECTION=sqlite`, eliminar o comentar `DB_DATABASE=siga_ae` y crear `database/database.sqlite`. Ejecutar las migraciones y los datos de demostración únicamente en una base nueva. La alternativa SQLite no sustituye la validación del plan con MySQL.

## Publicación

Todavía no se ha asignado un servidor. El código integrado está en GitHub; el despliegue público, la base remota y HTTPS quedan pendientes. No colocar `.env`, contraseñas, bases locales ni `vendor` en Git.
