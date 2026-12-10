-- SIGA-AE: Plazos de notas
-- Consultas sencillas de lectura.
USE siga_ae_validacion;

-- Q025 | Ver las fechas del registro de notas
SELECT id, grading_enabled, grading_starts_on, grading_ends_on
FROM course_offerings;

-- Q026 | Ver las solicitudes de ampliación pendientes
SELECT id, course_offering_id, requested_ends_on, reason
FROM grading_extension_requests
WHERE status = 'pendiente';

-- Q027 | Ver los diez últimos cambios de plazo
SELECT id, user_id, action, previous_ends_on, ends_on, reason
FROM grading_deadline_events
ORDER BY id DESC
LIMIT 10;

-- Q028 | Ver cursos cuyo registro fue deshabilitado por administración
SELECT id, course_id, grading_ends_on
FROM course_offerings
WHERE grading_enabled = 0;
