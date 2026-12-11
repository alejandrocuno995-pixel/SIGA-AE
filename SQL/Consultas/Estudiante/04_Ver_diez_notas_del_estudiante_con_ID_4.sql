-- Ver diez notas del estudiante con ID 4
-- Perfil: Estudiante.

SELECT grades.id, grades.enrollment_id, grades.score
FROM siga_ae_presentacion.grades
JOIN siga_ae_presentacion.enrollments ON grades.enrollment_id = enrollments.id
WHERE enrollments.student_id = 4
ORDER BY grades.id
LIMIT 10;
