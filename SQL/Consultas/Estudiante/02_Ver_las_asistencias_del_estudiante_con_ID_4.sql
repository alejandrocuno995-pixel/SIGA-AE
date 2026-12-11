-- Ver las asistencias del estudiante con ID 4
-- Perfil: Estudiante.

SELECT attendance_records.id, attendance_records.attendance_session_id, attendance_records.status
FROM siga_ae_presentacion.attendance_records
JOIN siga_ae_presentacion.enrollments ON attendance_records.enrollment_id = enrollments.id
WHERE enrollments.student_id = 4
ORDER BY attendance_records.id;
