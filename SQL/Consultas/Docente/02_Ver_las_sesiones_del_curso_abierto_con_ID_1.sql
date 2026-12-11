-- Ver las sesiones del curso abierto con ID 1
-- Perfil: Docente.

SELECT id, number, date, topic
FROM siga_ae_presentacion.attendance_sessions
WHERE course_offering_id = 1
ORDER BY number;
