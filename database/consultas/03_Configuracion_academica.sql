-- SIGA-AE | Configuración académica
-- Base real: siga_ae_validacion. Consultas de lectura para MariaDB.
-- Ejecute el archivo completo o incluya las variables SET al copiar una consulta.
USE siga_ae_validacion;

-- Ajuste estos filtros según el curso, usuario o período que desea consultar.
SET @id_periodo = (SELECT id FROM periods WHERE is_current = 1 ORDER BY id LIMIT 1);
SET @id_docente = (SELECT id FROM users WHERE username = 'ctorres' LIMIT 1);

-- Q015 | Consultar los períodos y el período vigente
SELECT id, name AS periodo, starts_on AS inicio, ends_on AS fin,
       CASE WHEN is_current = 1 THEN 'Vigente' ELSE 'No vigente' END AS estado
FROM periods ORDER BY starts_on DESC, id;

-- Q016 | Consultar los programas de estudios
SELECT id, code AS codigo, name AS programa FROM programs ORDER BY name;

-- Q017 | Consultar unidades didácticas con horas y créditos
SELECT c.id, p.name AS programa, c.code AS codigo, c.name AS unidad_didactica,
       c.total_hours AS horas_totales, c.credits AS creditos
FROM courses c JOIN programs p ON p.id = c.program_id ORDER BY p.name, c.name, c.id;

-- Q018 | Consultar los cursos abiertos con sus identificadores
SELECT co.id AS id_curso_abierto, c.code AS codigo_unidad, c.name AS unidad_didactica,
       pe.name AS periodo, CONCAT_WS(' ', d.first_name, d.last_name) AS docente,
       co.semester AS semestre, co.section AS seccion, co.turn AS turno,
       (SELECT COUNT(*) FROM enrollments e
        WHERE e.course_offering_id = co.id AND e.status = 'matriculado') AS matriculados_activos
FROM course_offerings co JOIN courses c ON c.id = co.course_id
JOIN periods pe ON pe.id = co.period_id JOIN users d ON d.id = co.teacher_id
ORDER BY pe.starts_on DESC, c.name, co.section, co.id;

-- Q019 | Consultar la carga de un docente en el período seleccionado
SELECT co.id AS id_curso_abierto, c.name AS unidad_didactica, pe.name AS periodo,
       co.semester AS semestre, co.section AS seccion, co.turn AS turno
FROM course_offerings co JOIN courses c ON c.id = co.course_id
JOIN periods pe ON pe.id = co.period_id
WHERE co.teacher_id = @id_docente AND co.period_id = @id_periodo
ORDER BY c.name, co.section, co.id;

-- Q020 | Consultar cuántos cursos y matrículas tiene cada período
SELECT pe.id, pe.name AS periodo,
       (SELECT COUNT(*) FROM course_offerings co WHERE co.period_id = pe.id) AS cursos_abiertos,
       (SELECT COUNT(*) FROM enrollments e JOIN course_offerings co ON co.id = e.course_offering_id
        WHERE co.period_id = pe.id AND e.status = 'matriculado') AS matriculas_activas
FROM periods pe ORDER BY pe.starts_on DESC, pe.id;
