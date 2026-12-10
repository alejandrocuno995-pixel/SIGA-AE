-- SIGA-AE | Evaluaciones, porcentajes y notas
-- Base real: siga_ae_validacion. Consultas de lectura para MariaDB.
-- Ejecute el archivo completo o incluya las variables SET al copiar una consulta.
USE siga_ae_validacion;

-- Ajuste estos filtros según el curso, usuario o período que desea consultar.
SET @id_curso = 1;
SET @id_estudiante = (SELECT id FROM users WHERE username = '2026002' LIMIT 1);

-- Q033 | Consultar los criterios del curso, incluidos los inactivos
SELECT id AS id_evaluacion, name AS evaluacion, type AS tipo, weight AS porcentaje,
       sort_order AS orden, indicator_number AS numero_indicador, grade_number AS numero_nota,
       is_active AS activo, is_gradable AS calificable
FROM evaluations WHERE course_offering_id = @id_curso ORDER BY sort_order, id;

-- Q034 | Comprobar que los criterios ordinarios activos suman cien por ciento
SELECT co.id AS id_curso_abierto, c.name AS unidad_didactica,
       COUNT(ev.id) AS criterios_ordinarios, COALESCE(SUM(ev.weight), 0) AS porcentaje_total,
       CASE WHEN COUNT(ev.id) > 0 AND ABS(COALESCE(SUM(ev.weight), 0) - 100) < 0.001
            THEN 'Completo' ELSE 'Revisar porcentajes' END AS estado
FROM course_offerings co JOIN courses c ON c.id = co.course_id
LEFT JOIN evaluations ev ON ev.course_offering_id = co.id AND ev.is_active = 1
     AND ev.is_gradable = 1 AND ev.type <> 'RECUPERACION'
WHERE co.id = @id_curso GROUP BY co.id, c.name;

-- Q035 | Consultar todas las notas registradas del curso
SELECT g.id AS id_nota, e.id AS id_matricula, u.academic_code AS codigo,
       CONCAT_WS(' ', u.first_name, u.last_name) AS estudiante,
       ev.name AS evaluacion, ev.type AS tipo, ev.weight AS porcentaje, g.score AS nota,
       ev.is_active AS criterio_activo, ev.is_gradable AS criterio_calificable,
       g.updated_at AS ultima_actualizacion
FROM grades g JOIN enrollments e ON e.id = g.enrollment_id
JOIN users u ON u.id = e.student_id JOIN evaluations ev ON ev.id = g.evaluation_id
WHERE e.course_offering_id = @id_curso ORDER BY u.last_name, u.first_name, ev.sort_order, ev.id;

-- Q036 | Consultar notas y aportes ordinarios de un estudiante
SELECT ev.id AS id_evaluacion, ev.name AS evaluacion, ev.weight AS porcentaje,
       g.score AS nota, ROUND(g.score * ev.weight / 100, 2) AS aporte_al_promedio
FROM enrollments e JOIN evaluations ev ON ev.course_offering_id = e.course_offering_id
LEFT JOIN grades g ON g.enrollment_id = e.id AND g.evaluation_id = ev.id
WHERE e.student_id = @id_estudiante AND e.course_offering_id = @id_curso
  AND ev.is_active = 1 AND ev.is_gradable = 1 AND ev.type <> 'RECUPERACION'
ORDER BY ev.sort_order, ev.id;

-- Q037 | Encontrar notas ordinarias que faltan por registrar
SELECT e.id AS id_matricula, u.academic_code AS codigo,
       CONCAT_WS(' ', u.first_name, u.last_name) AS estudiante, ev.name AS evaluacion
FROM enrollments e JOIN users u ON u.id = e.student_id
JOIN evaluations ev ON ev.course_offering_id = e.course_offering_id
LEFT JOIN grades g ON g.enrollment_id = e.id AND g.evaluation_id = ev.id
WHERE e.course_offering_id = @id_curso AND ev.is_active = 1 AND ev.is_gradable = 1
  AND ev.type <> 'RECUPERACION' AND g.score IS NULL
ORDER BY u.last_name, u.first_name, ev.sort_order, ev.id;

-- Q038 | Consultar notas de recuperación
SELECT e.id AS id_matricula, u.academic_code AS codigo,
       CONCAT_WS(' ', u.first_name, u.last_name) AS estudiante,
       ev.id AS id_evaluacion, ev.name AS recuperacion, g.score AS nota
FROM enrollments e JOIN users u ON u.id = e.student_id
JOIN evaluations ev ON ev.course_offering_id = e.course_offering_id
LEFT JOIN grades g ON g.enrollment_id = e.id AND g.evaluation_id = ev.id
WHERE e.course_offering_id = @id_curso AND ev.type = 'RECUPERACION'
  AND ev.is_active = 1 AND ev.is_gradable = 1
ORDER BY ev.sort_order, ev.id, u.last_name, u.first_name;

-- Q039 | Revisar el avance de ingreso por evaluación
SELECT ev.id AS id_evaluacion, ev.name AS evaluacion, ev.weight AS porcentaje,
       COUNT(e.id) AS matriculas, COUNT(g.score) AS notas_registradas,
       COUNT(e.id) - COUNT(g.score) AS notas_pendientes,
       ROUND(AVG(g.score), 2) AS media_de_notas_registradas
FROM evaluations ev LEFT JOIN enrollments e ON e.course_offering_id = ev.course_offering_id
LEFT JOIN grades g ON g.enrollment_id = e.id AND g.evaluation_id = ev.id
WHERE ev.course_offering_id = @id_curso AND ev.is_active = 1 AND ev.is_gradable = 1
GROUP BY ev.id, ev.name, ev.weight, ev.sort_order ORDER BY ev.sort_order, ev.id;
