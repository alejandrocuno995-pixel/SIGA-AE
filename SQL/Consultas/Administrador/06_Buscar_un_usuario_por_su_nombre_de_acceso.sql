-- Buscar un usuario por su nombre de acceso
-- Perfil: Administrador.

SELECT id, username, academic_code, first_name, last_name
FROM siga_ae_presentacion.users
WHERE username = 'ctorres';
