-- SIGA-AE | Consultas rápidas para revisar el sistema
-- Base real: siga_ae_validacion. Consultas de lectura para MariaDB.
-- Ejecute el archivo completo o incluya las variables SET al copiar una consulta.
USE siga_ae_validacion;

-- Q058 | Confirmar la base y el motor
SELECT DATABASE() AS base_actual, VERSION() AS motor, @@port AS puerto;

-- Q059 | Ver usuarios y códigos separados
SELECT id, username AS usuario, academic_code AS codigo, first_name AS nombres, last_name AS apellidos, status AS estado FROM users ORDER BY id;

-- Q060 | Ver matrículas con estudiante y curso
SELECT e.id AS matricula, u.academic_code AS codigo,
       CONCAT_WS(' ', u.first_name, u.last_name) AS estudiante, c.name AS unidad_didactica,
       pe.name AS periodo, e.status AS estado
FROM enrollments e JOIN users u ON u.id = e.student_id
JOIN course_offerings co ON co.id = e.course_offering_id
JOIN courses c ON c.id = co.course_id JOIN periods pe ON pe.id = co.period_id ORDER BY e.id;

-- Q061 | Ver las asistencias guardadas más recientemente
SELECT ar.id, u.academic_code AS codigo, s.number AS sesion, s.date AS fecha,
       c.name AS unidad_didactica, ar.status AS asistencia
FROM attendance_records ar JOIN enrollments e ON e.id = ar.enrollment_id
JOIN users u ON u.id = e.student_id JOIN attendance_sessions s ON s.id = ar.attendance_session_id
JOIN course_offerings co ON co.id = e.course_offering_id JOIN courses c ON c.id = co.course_id
ORDER BY ar.updated_at DESC, ar.id DESC LIMIT 25;

-- Q062 | Ver las notas guardadas más recientemente
SELECT g.id, u.academic_code AS codigo, c.name AS unidad_didactica,
       ev.name AS evaluacion, g.score AS nota, g.updated_at AS ultima_actualizacion
FROM grades g JOIN enrollments e ON e.id = g.enrollment_id JOIN users u ON u.id = e.student_id
JOIN evaluations ev ON ev.id = g.evaluation_id
JOIN course_offerings co ON co.id = e.course_offering_id JOIN courses c ON c.id = co.course_id
ORDER BY g.updated_at DESC, g.id DESC LIMIT 25;
