-- Contar las notas registradas del curso con ID 1
-- Perfil: Docente.

SELECT COUNT(grades.score) AS notas_registradas
FROM siga_ae_presentacion.grades
JOIN siga_ae_presentacion.enrollments ON grades.enrollment_id = enrollments.id
WHERE enrollments.course_offering_id = 1;
