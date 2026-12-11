-- Ver las notas menores que 13 del curso con ID 1
-- Perfil: Docente.

SELECT grades.id, grades.enrollment_id, grades.evaluation_id, grades.score
FROM siga_ae_presentacion.grades
JOIN siga_ae_presentacion.enrollments ON grades.enrollment_id = enrollments.id
WHERE enrollments.course_offering_id = 1 AND grades.score < 13;
