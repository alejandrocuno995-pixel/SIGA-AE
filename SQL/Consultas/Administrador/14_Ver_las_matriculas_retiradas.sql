-- Ver las matrículas retiradas
-- Perfil: Administrador.

SELECT id, student_id, course_offering_id
FROM siga_ae_presentacion.enrollments
WHERE status = 'retirado';
