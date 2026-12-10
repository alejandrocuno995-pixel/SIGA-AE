-- SIGA-AE | Usuarios y perfiles
-- Base real: siga_ae_validacion. Consultas de lectura para MariaDB.
-- Ejecute el archivo completo o incluya las variables SET al copiar una consulta.
USE siga_ae_validacion;

-- Ajuste estos filtros según el curso, usuario o período que desea consultar.
SET @busqueda = '2026002';

-- Q008 | Listar los usuarios y distinguir el usuario del código académico
SELECT u.id, u.username AS usuario, u.academic_code AS codigo,
       CONCAT_WS(' ', u.first_name, u.last_name) AS nombre_completo, u.email AS correo,
       u.status AS estado, GROUP_CONCAT(r.name ORDER BY r.id SEPARATOR ', ') AS perfil
FROM users u
LEFT JOIN role_user ru ON ru.user_id = u.id
LEFT JOIN roles r ON r.id = ru.role_id
GROUP BY u.id, u.username, u.academic_code, u.first_name, u.last_name, u.email, u.status
ORDER BY u.last_name, u.first_name, u.id;

-- Q009 | Buscar por usuario, código, correo o nombre
SELECT id, username AS usuario, academic_code AS codigo,
       CONCAT_WS(' ', first_name, last_name) AS nombre_completo, email AS correo, status AS estado
FROM users
WHERE username LIKE CONCAT('%', @busqueda, '%')
   OR academic_code LIKE CONCAT('%', @busqueda, '%')
   OR email LIKE CONCAT('%', @busqueda, '%')
   OR CONCAT_WS(' ', first_name, last_name) LIKE CONCAT('%', @busqueda, '%')
ORDER BY last_name, first_name, id;

-- Q010 | Contar usuarios activos y bloqueados por perfil
SELECT r.name AS perfil, u.status AS estado, COUNT(*) AS usuarios
FROM roles r JOIN role_user ru ON ru.role_id = r.id JOIN users u ON u.id = ru.user_id
GROUP BY r.id, r.name, u.status ORDER BY r.id, u.status;

-- Q011 | Consultar los docentes
SELECT u.id, u.username AS usuario, u.academic_code AS codigo,
       CONCAT_WS(' ', u.first_name, u.last_name) AS docente, u.status AS estado
FROM users u
WHERE EXISTS (SELECT 1 FROM role_user ru JOIN roles r ON r.id = ru.role_id
              WHERE ru.user_id = u.id AND r.name = 'Docente')
ORDER BY u.last_name, u.first_name, u.id;

-- Q012 | Revisar cuentas que todavía no tienen código académico
SELECT id, username AS usuario, CONCAT_WS(' ', first_name, last_name) AS nombre_completo,
       status AS estado
FROM users WHERE academic_code IS NULL OR TRIM(academic_code) = '' ORDER BY id;

-- Q013 | Consultar las asignaciones de permisos guardadas por perfil
SELECT r.name AS perfil, p.name AS permiso, p.slug AS identificador_del_permiso
FROM roles r LEFT JOIN permission_role pr ON pr.role_id = r.id
LEFT JOIN permissions p ON p.id = pr.permission_id
ORDER BY r.id, p.sort_order, p.id;

-- Q014 | Revisar el último acceso de cada cuenta
SELECT id, username AS usuario, status AS estado, last_login_at AS ultimo_acceso,
       must_change_password AS debe_cambiar_contrasena
FROM users ORDER BY last_login_at DESC, id;
