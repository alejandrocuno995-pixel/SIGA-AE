-- SIGA-AE | Consolidados académicos
-- Base real: siga_ae_validacion. Consultas de lectura para MariaDB.
-- Ejecute el archivo completo o incluya las variables SET al copiar una consulta.
USE siga_ae_validacion;

-- Ajuste estos filtros según el curso, usuario o período que desea consultar.
SET @id_curso = 1;
SET @id_estudiante = (SELECT id FROM users WHERE username = '2026002' LIMIT 1);
SET @id_periodo = (SELECT id FROM periods WHERE is_current = 1 ORDER BY id LIMIT 1);
SET @nota_aprobatoria = 13;
SET @limite_fi = 30;

-- Q045 | Consultar el acta consolidada de un curso con las reglas del sistema
WITH sesiones AS (
    SELECT course_offering_id, COUNT(*) AS total_sesiones
    FROM attendance_sessions GROUP BY course_offering_id
), registros AS (
    SELECT enrollment_id, COUNT(*) AS registros,
           SUM(status = 'P') AS presentes, SUM(status = 'T') AS tardanzas,
           SUM(status = 'FI') AS faltas_injustificadas, SUM(status = 'FJ') AS faltas_justificadas
    FROM attendance_records GROUP BY enrollment_id
), cantidades AS (
    SELECT e.id AS id_matricula, e.student_id, e.course_offering_id, e.status AS estado_matricula,
           GREATEST(COALESCE(s.total_sesiones, 0), COALESCE(r.registros, 0)) AS total_sesiones,
           COALESCE(r.registros, 0) AS registros,
           COALESCE(r.presentes, 0) AS presentes, COALESCE(r.tardanzas, 0) AS tardanzas,
           COALESCE(r.faltas_injustificadas, 0) AS faltas_injustificadas,
           COALESCE(r.faltas_justificadas, 0) AS faltas_justificadas
    FROM enrollments e LEFT JOIN sesiones s ON s.course_offering_id = e.course_offering_id
    LEFT JOIN registros r ON r.enrollment_id = e.id
), asistencia AS (
    SELECT ca.*, COALESCE(ROUND(100.0 * faltas_injustificadas / NULLIF(total_sesiones, 0), 2), 0.00) AS porcentaje_fi
    FROM cantidades ca
), notas_ordinarias AS (
    SELECT e.id AS id_matricula, COUNT(ev.id) AS criterios, COUNT(g.score) AS notas_registradas,
           COALESCE(SUM(ev.weight), 0) AS total_porcentaje,
           ROUND(COALESCE(SUM(g.score * ev.weight / 100), 0), 2) AS suma_ponderada
    FROM enrollments e LEFT JOIN evaluations ev ON ev.course_offering_id = e.course_offering_id
         AND ev.is_active = 1 AND ev.is_gradable = 1 AND ev.type <> 'RECUPERACION'
    LEFT JOIN grades g ON g.enrollment_id = e.id AND g.evaluation_id = ev.id
    GROUP BY e.id
), recuperaciones AS (
    SELECT id, course_offering_id,
           ROW_NUMBER() OVER (PARTITION BY course_offering_id ORDER BY sort_order, id) AS posicion
    FROM evaluations WHERE type = 'RECUPERACION' AND is_active = 1 AND is_gradable = 1
), promedios AS (
    SELECT e.id AS id_matricula, e.student_id, e.course_offering_id, e.status AS estado_matricula,
           CASE WHEN n.criterios > 0 AND ABS(n.total_porcentaje - 100) < 0.001
                          AND n.notas_registradas = n.criterios
                THEN n.suma_ponderada ELSE NULL END AS promedio,
           g.score AS nota_recuperacion, a.porcentaje_fi
    FROM enrollments e JOIN notas_ordinarias n ON n.id_matricula = e.id
    JOIN asistencia a ON a.id_matricula = e.id
    LEFT JOIN recuperaciones r ON r.course_offering_id = e.course_offering_id AND r.posicion = 1
    LEFT JOIN grades g ON g.enrollment_id = e.id AND g.evaluation_id = r.id
), notas_finales AS (
    SELECT p.*, CASE WHEN p.promedio IS NULL THEN NULL
           ELSE GREATEST(FLOOR(p.promedio + 0.5),
                         COALESCE(FLOOR(p.nota_recuperacion + 0.5), FLOOR(p.promedio + 0.5)))
           END AS nota_final
    FROM promedios p
), resultados AS (
    SELECT n.*, CASE WHEN n.porcentaje_fi > @limite_fi THEN 'DPI'
                    WHEN n.promedio IS NULL THEN 'Pendiente'
                    WHEN n.nota_final >= @nota_aprobatoria THEN 'Aprobado'
                    ELSE 'Desaprobado' END AS condicion
    FROM notas_finales n
)

SELECT r.id_matricula, u.academic_code AS codigo,
       CONCAT_WS(' ', u.first_name, u.last_name) AS estudiante,
       r.estado_matricula, r.promedio, r.nota_recuperacion, r.nota_final,
       r.porcentaje_fi, r.condicion
FROM resultados r JOIN users u ON u.id = r.student_id
WHERE r.course_offering_id = @id_curso ORDER BY u.last_name, u.first_name, r.id_matricula;

-- Q046 | Consultar la boleta resumida de un estudiante en un período
WITH sesiones AS (
    SELECT course_offering_id, COUNT(*) AS total_sesiones
    FROM attendance_sessions GROUP BY course_offering_id
), registros AS (
    SELECT enrollment_id, COUNT(*) AS registros,
           SUM(status = 'P') AS presentes, SUM(status = 'T') AS tardanzas,
           SUM(status = 'FI') AS faltas_injustificadas, SUM(status = 'FJ') AS faltas_justificadas
    FROM attendance_records GROUP BY enrollment_id
), cantidades AS (
    SELECT e.id AS id_matricula, e.student_id, e.course_offering_id, e.status AS estado_matricula,
           GREATEST(COALESCE(s.total_sesiones, 0), COALESCE(r.registros, 0)) AS total_sesiones,
           COALESCE(r.registros, 0) AS registros,
           COALESCE(r.presentes, 0) AS presentes, COALESCE(r.tardanzas, 0) AS tardanzas,
           COALESCE(r.faltas_injustificadas, 0) AS faltas_injustificadas,
           COALESCE(r.faltas_justificadas, 0) AS faltas_justificadas
    FROM enrollments e LEFT JOIN sesiones s ON s.course_offering_id = e.course_offering_id
    LEFT JOIN registros r ON r.enrollment_id = e.id
), asistencia AS (
    SELECT ca.*, COALESCE(ROUND(100.0 * faltas_injustificadas / NULLIF(total_sesiones, 0), 2), 0.00) AS porcentaje_fi
    FROM cantidades ca
), notas_ordinarias AS (
    SELECT e.id AS id_matricula, COUNT(ev.id) AS criterios, COUNT(g.score) AS notas_registradas,
           COALESCE(SUM(ev.weight), 0) AS total_porcentaje,
           ROUND(COALESCE(SUM(g.score * ev.weight / 100), 0), 2) AS suma_ponderada
    FROM enrollments e LEFT JOIN evaluations ev ON ev.course_offering_id = e.course_offering_id
         AND ev.is_active = 1 AND ev.is_gradable = 1 AND ev.type <> 'RECUPERACION'
    LEFT JOIN grades g ON g.enrollment_id = e.id AND g.evaluation_id = ev.id
    GROUP BY e.id
), recuperaciones AS (
    SELECT id, course_offering_id,
           ROW_NUMBER() OVER (PARTITION BY course_offering_id ORDER BY sort_order, id) AS posicion
    FROM evaluations WHERE type = 'RECUPERACION' AND is_active = 1 AND is_gradable = 1
), promedios AS (
    SELECT e.id AS id_matricula, e.student_id, e.course_offering_id, e.status AS estado_matricula,
           CASE WHEN n.criterios > 0 AND ABS(n.total_porcentaje - 100) < 0.001
                          AND n.notas_registradas = n.criterios
                THEN n.suma_ponderada ELSE NULL END AS promedio,
           g.score AS nota_recuperacion, a.porcentaje_fi
    FROM enrollments e JOIN notas_ordinarias n ON n.id_matricula = e.id
    JOIN asistencia a ON a.id_matricula = e.id
    LEFT JOIN recuperaciones r ON r.course_offering_id = e.course_offering_id AND r.posicion = 1
    LEFT JOIN grades g ON g.enrollment_id = e.id AND g.evaluation_id = r.id
), notas_finales AS (
    SELECT p.*, CASE WHEN p.promedio IS NULL THEN NULL
           ELSE GREATEST(FLOOR(p.promedio + 0.5),
                         COALESCE(FLOOR(p.nota_recuperacion + 0.5), FLOOR(p.promedio + 0.5)))
           END AS nota_final
    FROM promedios p
), resultados AS (
    SELECT n.*, CASE WHEN n.porcentaje_fi > @limite_fi THEN 'DPI'
                    WHEN n.promedio IS NULL THEN 'Pendiente'
                    WHEN n.nota_final >= @nota_aprobatoria THEN 'Aprobado'
                    ELSE 'Desaprobado' END AS condicion
    FROM notas_finales n
)

SELECT c.code AS codigo_unidad, c.name AS unidad_didactica, pe.name AS periodo,
       r.estado_matricula, r.promedio, r.nota_recuperacion, r.nota_final,
       r.porcentaje_fi, r.condicion
FROM resultados r JOIN course_offerings co ON co.id = r.course_offering_id
JOIN courses c ON c.id = co.course_id JOIN periods pe ON pe.id = co.period_id
WHERE r.student_id = @id_estudiante AND co.period_id = @id_periodo ORDER BY c.name, co.id;

-- Q047 | Contar aprobados, desaprobados, pendientes y DPI de un curso
WITH sesiones AS (
    SELECT course_offering_id, COUNT(*) AS total_sesiones
    FROM attendance_sessions GROUP BY course_offering_id
), registros AS (
    SELECT enrollment_id, COUNT(*) AS registros,
           SUM(status = 'P') AS presentes, SUM(status = 'T') AS tardanzas,
           SUM(status = 'FI') AS faltas_injustificadas, SUM(status = 'FJ') AS faltas_justificadas
    FROM attendance_records GROUP BY enrollment_id
), cantidades AS (
    SELECT e.id AS id_matricula, e.student_id, e.course_offering_id, e.status AS estado_matricula,
           GREATEST(COALESCE(s.total_sesiones, 0), COALESCE(r.registros, 0)) AS total_sesiones,
           COALESCE(r.registros, 0) AS registros,
           COALESCE(r.presentes, 0) AS presentes, COALESCE(r.tardanzas, 0) AS tardanzas,
           COALESCE(r.faltas_injustificadas, 0) AS faltas_injustificadas,
           COALESCE(r.faltas_justificadas, 0) AS faltas_justificadas
    FROM enrollments e LEFT JOIN sesiones s ON s.course_offering_id = e.course_offering_id
    LEFT JOIN registros r ON r.enrollment_id = e.id
), asistencia AS (
    SELECT ca.*, COALESCE(ROUND(100.0 * faltas_injustificadas / NULLIF(total_sesiones, 0), 2), 0.00) AS porcentaje_fi
    FROM cantidades ca
), notas_ordinarias AS (
    SELECT e.id AS id_matricula, COUNT(ev.id) AS criterios, COUNT(g.score) AS notas_registradas,
           COALESCE(SUM(ev.weight), 0) AS total_porcentaje,
           ROUND(COALESCE(SUM(g.score * ev.weight / 100), 0), 2) AS suma_ponderada
    FROM enrollments e LEFT JOIN evaluations ev ON ev.course_offering_id = e.course_offering_id
         AND ev.is_active = 1 AND ev.is_gradable = 1 AND ev.type <> 'RECUPERACION'
    LEFT JOIN grades g ON g.enrollment_id = e.id AND g.evaluation_id = ev.id
    GROUP BY e.id
), recuperaciones AS (
    SELECT id, course_offering_id,
           ROW_NUMBER() OVER (PARTITION BY course_offering_id ORDER BY sort_order, id) AS posicion
    FROM evaluations WHERE type = 'RECUPERACION' AND is_active = 1 AND is_gradable = 1
), promedios AS (
    SELECT e.id AS id_matricula, e.student_id, e.course_offering_id, e.status AS estado_matricula,
           CASE WHEN n.criterios > 0 AND ABS(n.total_porcentaje - 100) < 0.001
                          AND n.notas_registradas = n.criterios
                THEN n.suma_ponderada ELSE NULL END AS promedio,
           g.score AS nota_recuperacion, a.porcentaje_fi
    FROM enrollments e JOIN notas_ordinarias n ON n.id_matricula = e.id
    JOIN asistencia a ON a.id_matricula = e.id
    LEFT JOIN recuperaciones r ON r.course_offering_id = e.course_offering_id AND r.posicion = 1
    LEFT JOIN grades g ON g.enrollment_id = e.id AND g.evaluation_id = r.id
), notas_finales AS (
    SELECT p.*, CASE WHEN p.promedio IS NULL THEN NULL
           ELSE GREATEST(FLOOR(p.promedio + 0.5),
                         COALESCE(FLOOR(p.nota_recuperacion + 0.5), FLOOR(p.promedio + 0.5)))
           END AS nota_final
    FROM promedios p
), resultados AS (
    SELECT n.*, CASE WHEN n.porcentaje_fi > @limite_fi THEN 'DPI'
                    WHEN n.promedio IS NULL THEN 'Pendiente'
                    WHEN n.nota_final >= @nota_aprobatoria THEN 'Aprobado'
                    ELSE 'Desaprobado' END AS condicion
    FROM notas_finales n
)

SELECT condicion, COUNT(*) AS estudiantes
FROM resultados WHERE course_offering_id = @id_curso GROUP BY condicion ORDER BY condicion;
