-- SIGA-AE: Datos básicos para actas y boletas
-- Consultas sencillas de lectura.
USE siga_ae_validacion;

-- Q029 | Ver cada matrícula con el nombre del estudiante
SELECT enrollments.id, users.first_name, users.last_name, enrollments.status
FROM enrollments
JOIN users ON enrollments.student_id = users.id;

-- Q030 | Ver notas con el nombre de la evaluación
SELECT grades.enrollment_id, evaluations.name, grades.score
FROM grades
JOIN evaluations ON grades.evaluation_id = evaluations.id;

-- Q031 | Ver los cursos abiertos con el nombre de la unidad didáctica
SELECT course_offerings.id, courses.name, course_offerings.section
FROM course_offerings
JOIN courses ON course_offerings.course_id = courses.id;
