-- Ver las faltas injustificadas del curso con ID 1
-- Perfil: Docente.

SELECT attendance_records.id, attendance_records.attendance_session_id, attendance_records.enrollment_id
FROM siga_ae_presentacion.attendance_records
JOIN siga_ae_presentacion.attendance_sessions ON attendance_records.attendance_session_id = attendance_sessions.id
WHERE attendance_sessions.course_offering_id = 1
AND attendance_records.status = 'FI';
