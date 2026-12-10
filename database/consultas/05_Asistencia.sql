-- SIGA-AE: Sesiones y asistencia
-- Consultas sencillas de lectura.
USE siga_ae_validacion;

-- Q017 | Ver las sesiones del curso abierto con ID 1
SELECT id, number, date, topic
FROM attendance_sessions
WHERE course_offering_id = 1
ORDER BY number;

-- Q018 | Ver veinte registros de asistencia
SELECT id, attendance_session_id, enrollment_id, status
FROM attendance_records
ORDER BY id
LIMIT 20;

-- Q019 | Ver las faltas injustificadas
SELECT id, attendance_session_id, enrollment_id
FROM attendance_records
WHERE status = 'FI';

-- Q020 | Contar los registros de cada estado de asistencia
SELECT status, COUNT(*) AS cantidad
FROM attendance_records
GROUP BY status;
