-- SIGA-AE | Sesiones y asistencia
-- Base real: siga_ae_validacion. Consultas de lectura para MariaDB.
-- Ejecute el archivo completo o incluya las variables SET al copiar una consulta.
USE siga_ae_validacion;

-- Ajuste estos filtros según el curso, usuario o período que desea consultar.
SET @id_curso = 1;
SET @id_estudiante = (SELECT id FROM users WHERE username = '2026002' LIMIT 1);
SET @fecha_sesion = (SELECT MAX(date) FROM attendance_sessions WHERE course_offering_id = @id_curso);
SET @limite_fi = 30;

-- Q026 | Consultar las sesiones del curso
SELECT id AS id_sesion, number AS numero_sesion, date AS fecha, topic AS tema
FROM attendance_sessions WHERE course_offering_id = @id_curso ORDER BY number, id;

-- Q027 | Consultar el pase de lista de la fecha seleccionada
SELECT s.id AS id_sesion, s.number AS sesion, s.date AS fecha,
       u.academic_code AS codigo, CONCAT_WS(' ', u.first_name, u.last_name) AS estudiante,
       COALESCE(ar.status, 'Sin registro') AS asistencia
FROM attendance_sessions s JOIN enrollments e ON e.course_offering_id = s.course_offering_id
JOIN users u ON u.id = e.student_id
LEFT JOIN attendance_records ar ON ar.attendance_session_id = s.id AND ar.enrollment_id = e.id
WHERE s.course_offering_id = @id_curso AND s.date = @fecha_sesion
ORDER BY s.number, u.last_name, u.first_name, e.id;

-- Q028 | Consultar el detalle de asistencia de un estudiante
SELECT s.number AS sesion, s.date AS fecha, s.topic AS tema,
       COALESCE(ar.status, 'Sin registro') AS asistencia, ar.justification AS motivo,
       ar.justification_document_number AS documento
FROM enrollments e JOIN attendance_sessions s ON s.course_offering_id = e.course_offering_id
LEFT JOIN attendance_records ar ON ar.enrollment_id = e.id AND ar.attendance_session_id = s.id
WHERE e.student_id = @id_estudiante AND e.course_offering_id = @id_curso ORDER BY s.number, s.id;

-- Q029 | Consultar el consolidado y el porcentaje de faltas del curso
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
)
SELECT a.id_matricula, u.academic_code AS codigo, CONCAT_WS(' ', u.first_name, u.last_name) AS estudiante,
       a.estado_matricula, a.total_sesiones, a.presentes AS P, a.tardanzas AS T,
       a.faltas_injustificadas AS FI, a.faltas_justificadas AS FJ,
       a.total_sesiones - a.registros AS sesiones_sin_registro, a.porcentaje_fi,
       CASE WHEN a.porcentaje_fi > @limite_fi THEN 'DPI' ELSE 'Regular' END AS situacion
FROM asistencia a JOIN users u ON u.id = a.student_id
WHERE a.course_offering_id = @id_curso ORDER BY u.last_name, u.first_name, a.id_matricula;

-- Q030 | Consultar estudiantes que superan el límite de faltas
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
)
SELECT a.id_matricula, u.academic_code AS codigo,
       CONCAT_WS(' ', u.first_name, u.last_name) AS estudiante,
       a.faltas_injustificadas AS FI, a.total_sesiones, a.porcentaje_fi
FROM asistencia a JOIN users u ON u.id = a.student_id
WHERE a.course_offering_id = @id_curso AND a.porcentaje_fi > @limite_fi
ORDER BY a.porcentaje_fi DESC, a.id_matricula;

-- Q031 | Consultar faltas justificadas con documento y responsable
SELECT ar.id AS id_asistencia, s.number AS sesion, s.date AS fecha,
       u.academic_code AS codigo, CONCAT_WS(' ', u.first_name, u.last_name) AS estudiante,
       ar.justification AS motivo, ar.justification_document_number AS documento,
       CONCAT_WS(' ', responsable.first_name, responsable.last_name) AS responsable,
       ar.justified_at AS fecha_justificacion,
       CASE WHEN ar.justification_attachment_path IS NULL THEN 'No' ELSE 'Sí' END AS tiene_adjunto
FROM attendance_records ar JOIN attendance_sessions s ON s.id = ar.attendance_session_id
JOIN enrollments e ON e.id = ar.enrollment_id JOIN users u ON u.id = e.student_id
LEFT JOIN users responsable ON responsable.id = ar.justified_by
WHERE e.course_offering_id = @id_curso AND ar.status = 'FJ'
ORDER BY s.date DESC, s.number, u.last_name, u.first_name;

-- Q032 | Consultar los totales por sesión sin mezclar cursos
SELECT s.id AS id_sesion, s.number AS sesion, s.date AS fecha,
       COUNT(ar.id) AS asistencias_guardadas, COALESCE(SUM(ar.status = 'P'), 0) AS P,
       COALESCE(SUM(ar.status = 'T'), 0) AS T, COALESCE(SUM(ar.status = 'FI'), 0) AS FI,
       COALESCE(SUM(ar.status = 'FJ'), 0) AS FJ
FROM attendance_sessions s LEFT JOIN attendance_records ar ON ar.attendance_session_id = s.id
WHERE s.course_offering_id = @id_curso GROUP BY s.id, s.number, s.date ORDER BY s.number, s.id;
