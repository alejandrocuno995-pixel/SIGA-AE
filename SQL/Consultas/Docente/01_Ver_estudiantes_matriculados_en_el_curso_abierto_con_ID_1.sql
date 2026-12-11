-- Ver estudiantes matriculados en el curso abierto con ID 1
-- Perfil: Docente.

SELECT id, student_id, status
FROM siga_ae_presentacion.enrollments
WHERE course_offering_id = 1 AND status = 'matriculado';
