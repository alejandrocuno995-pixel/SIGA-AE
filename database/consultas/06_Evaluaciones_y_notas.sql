-- SIGA-AE: Evaluaciones y notas
-- Consultas sencillas de lectura.
USE siga_ae_validacion;

-- Q021 | Ver las evaluaciones del curso abierto con ID 1
SELECT id, name, type, weight, is_active
FROM evaluations
WHERE course_offering_id = 1;

-- Q022 | Ver las notas guardadas
SELECT id, enrollment_id, evaluation_id, score
FROM grades
ORDER BY id;

-- Q023 | Ver notas individuales menores que 13
SELECT id, enrollment_id, evaluation_id, score
FROM grades
WHERE score < 13;

-- Q024 | Contar las notas que tienen un valor registrado
SELECT COUNT(score) AS notas_registradas FROM grades;
