-- SIGA-AE: Revisiones sencillas de datos
-- Consultas sencillas de lectura.
USE siga_ae_validacion;

-- Q032 | Buscar notas fuera de la escala de cero a veinte
SELECT id, score
FROM grades
WHERE score < 0 OR score > 20;

-- Q033 | Buscar estados de asistencia no reconocidos
SELECT id, status
FROM attendance_records
WHERE status NOT IN ('P', 'T', 'FI', 'FJ');

-- Q034 | Buscar un cierre de notas anterior a su fecha de inicio
SELECT id, grading_starts_on, grading_ends_on
FROM course_offerings
WHERE grading_ends_on < grading_starts_on;

-- Q035 | Buscar porcentajes fuera del intervalo de cero a cien
SELECT id, name, weight
FROM evaluations
WHERE weight < 0 OR weight > 100;
