-- Contar las asistencias por estado del curso con ID 1
-- Perfil: Docente.

SELECT attendance_records.status, COUNT(*) AS cantidad
FROM siga_ae_presentacion.attendance_records
JOIN siga_ae_presentacion.attendance_sessions ON attendance_records.attendance_session_id = attendance_sessions.id
WHERE attendance_sessions.course_offering_id = 1
GROUP BY attendance_records.status;
