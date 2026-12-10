-- SIGA-AE | Matrículas e historial
-- Base real: siga_ae_validacion. Consultas de lectura para MariaDB.
-- Ejecute el archivo completo o incluya las variables SET al copiar una consulta.
USE siga_ae_validacion;

-- Ajuste estos filtros según el curso, usuario o período que desea consultar.
SET @id_curso = 1;
SET @id_estudiante = (SELECT id FROM users WHERE username = '2026002' LIMIT 1);
SET @id_periodo = (SELECT id FROM periods WHERE is_current = 1 ORDER BY id LIMIT 1);

-- Q021 | Listar las matrículas de un curso, incluyendo su estado
SELECT e.id AS id_matricula, u.username AS usuario, u.academic_code AS codigo,
       CONCAT_WS(' ', u.first_name, u.last_name) AS estudiante,
       e.status AS estado_matricula, u.status AS estado_cuenta, e.created_at AS fecha_registro
FROM enrollments e JOIN users u ON u.id = e.student_id
WHERE e.course_offering_id = @id_curso ORDER BY u.last_name, u.first_name, e.id;

-- Q022 | Consultar únicamente estudiantes matriculados en el curso
SELECT e.id AS id_matricula, u.academic_code AS codigo,
       CONCAT_WS(' ', u.first_name, u.last_name) AS estudiante
FROM enrollments e JOIN users u ON u.id = e.student_id
WHERE e.course_offering_id = @id_curso AND e.status = 'matriculado'
ORDER BY u.last_name, u.first_name, e.id;

-- Q023 | Consultar el historial de matrículas de un estudiante
SELECT e.id AS id_matricula, c.name AS unidad_didactica, pe.name AS periodo,
       co.semester AS semestre, co.section AS seccion, co.turn AS turno,
       e.status AS estado_matricula
FROM enrollments e JOIN course_offerings co ON co.id = e.course_offering_id
JOIN courses c ON c.id = co.course_id JOIN periods pe ON pe.id = co.period_id
WHERE e.student_id = @id_estudiante ORDER BY pe.starts_on DESC, c.name, e.id;

-- Q024 | Buscar estudiantes activos sin matrícula en el curso seleccionado
SELECT u.id AS id_estudiante, u.academic_code AS codigo,
       CONCAT_WS(' ', u.first_name, u.last_name) AS estudiante
FROM users u WHERE u.status = 'activo'
AND EXISTS (SELECT 1 FROM role_user ru JOIN roles r ON r.id = ru.role_id
            WHERE ru.user_id = u.id AND r.name = 'Estudiante')
AND NOT EXISTS (SELECT 1 FROM enrollments e
                WHERE e.student_id = u.id AND e.course_offering_id = @id_curso)
ORDER BY u.last_name, u.first_name, u.id;

-- Q025 | Contar las matrículas por estado en el período seleccionado
SELECT e.status AS estado_matricula, COUNT(*) AS matriculas
FROM enrollments e JOIN course_offerings co ON co.id = e.course_offering_id
WHERE co.period_id = @id_periodo GROUP BY e.status ORDER BY e.status;
