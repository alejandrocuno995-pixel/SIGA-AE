-- SIGA-AE: Usuarios
-- Consultas sencillas de lectura.
USE siga_ae_validacion;

-- Q005 | Ver usuarios y códigos separados
SELECT id, username, academic_code, first_name, last_name, status
FROM users;

-- Q006 | Buscar un usuario por su nombre de acceso
SELECT id, username, academic_code, first_name, last_name
FROM users
WHERE username = 'ctorres';

-- Q007 | Ver los usuarios activos
SELECT id, username, first_name, last_name
FROM users
WHERE status = 'activo';

-- Q008 | Contar cuántos usuarios existen
SELECT COUNT(*) AS total_usuarios FROM users;
