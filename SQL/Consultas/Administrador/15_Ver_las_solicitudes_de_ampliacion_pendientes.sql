-- Ver las solicitudes de ampliación pendientes
-- Perfil: Administrador.

SELECT id, course_offering_id, requested_ends_on, reason
FROM siga_ae_presentacion.grading_extension_requests
WHERE status = 'pendiente';
