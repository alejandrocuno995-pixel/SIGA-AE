-- SIGA-AE: Consultas rápidas
-- Consultas sencillas de lectura.
USE siga_ae_validacion;

-- Q036 | Ver usuarios y códigos
SELECT id, username, academic_code FROM users;

-- Q037 | Ver las unidades didácticas
SELECT id, name FROM courses;

-- Q038 | Contar las matrículas
SELECT COUNT(*) AS total_matriculas FROM enrollments;

-- Q039 | Contar las asistencias guardadas
SELECT COUNT(*) AS total_asistencias FROM attendance_records;

-- Q040 | Ver diez notas guardadas
SELECT id, enrollment_id, score
FROM grades
ORDER BY id
LIMIT 10;
