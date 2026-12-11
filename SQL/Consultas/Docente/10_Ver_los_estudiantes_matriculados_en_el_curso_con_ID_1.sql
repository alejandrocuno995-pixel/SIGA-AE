-- Ver los estudiantes matriculados en el curso con ID 1
-- Perfil: Docente.

SELECT enrollments.id, users.first_name, users.last_name, enrollments.status
FROM siga_ae_presentacion.enrollments
JOIN siga_ae_presentacion.users ON enrollments.student_id = users.id
WHERE enrollments.course_offering_id = 1;
