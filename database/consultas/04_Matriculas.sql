-- SIGA-AE: Matrículas
-- Consultas sencillas de lectura.
USE siga_ae_validacion;

-- Q013 | Ver todas las matrículas
SELECT id, student_id, course_offering_id, status FROM enrollments;

-- Q014 | Ver estudiantes matriculados en el curso abierto con ID 1
SELECT id, student_id, status
FROM enrollments
WHERE course_offering_id = 1 AND status = 'matriculado';

-- Q015 | Ver las matrículas del estudiante con ID 4
SELECT id, course_offering_id, status
FROM enrollments
WHERE student_id = 4;

-- Q016 | Ver las matrículas retiradas
SELECT id, student_id, course_offering_id
FROM enrollments
WHERE status = 'retirado';
