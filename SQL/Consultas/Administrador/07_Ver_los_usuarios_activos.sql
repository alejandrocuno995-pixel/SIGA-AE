-- Ver los usuarios activos
-- Perfil: Administrador.

SELECT id, username, first_name, last_name
FROM siga_ae_presentacion.users
WHERE status = 'activo';
