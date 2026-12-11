-- Ver las notas y evaluaciones del estudiante con ID 4
-- Perfil: Estudiante.

SELECT evaluations.name, grades.score
FROM siga_ae_presentacion.grades
JOIN siga_ae_presentacion.evaluations ON grades.evaluation_id = evaluations.id
JOIN siga_ae_presentacion.enrollments ON grades.enrollment_id = enrollments.id
WHERE enrollments.student_id = 4;
