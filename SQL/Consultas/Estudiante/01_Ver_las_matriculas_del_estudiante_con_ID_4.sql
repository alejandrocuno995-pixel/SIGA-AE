-- Ver las matrículas del estudiante con ID 4
-- Perfil: Estudiante.

SELECT id, course_offering_id, status
FROM siga_ae_presentacion.enrollments
WHERE student_id = 4;
