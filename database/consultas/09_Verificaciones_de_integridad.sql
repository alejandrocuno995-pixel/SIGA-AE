-- SIGA-AE | Consultas para detectar inconsistencias
-- Base real: siga_ae_validacion. Consultas de lectura para MariaDB.
-- Ejecute el archivo completo o incluya las variables SET al copiar una consulta.
USE siga_ae_validacion;

-- Q048 | Detectar usuarios sin perfil o con más de un perfil
SELECT u.id, u.username AS usuario, COUNT(ru.role_id) AS cantidad_perfiles
FROM users u LEFT JOIN role_user ru ON ru.user_id = u.id
GROUP BY u.id, u.username HAVING COUNT(ru.role_id) <> 1 ORDER BY u.id;

-- Q049 | Detectar códigos académicos repetidos
SELECT academic_code AS codigo, COUNT(*) AS repeticiones FROM users
WHERE academic_code IS NOT NULL GROUP BY academic_code HAVING COUNT(*) > 1;

-- Q050 | Detectar matrículas duplicadas
SELECT course_offering_id AS id_curso_abierto, student_id AS id_estudiante, COUNT(*) AS repeticiones
FROM enrollments GROUP BY course_offering_id, student_id HAVING COUNT(*) > 1;

-- Q051 | Detectar notas repetidas para la misma matrícula y evaluación
SELECT enrollment_id AS id_matricula, evaluation_id AS id_evaluacion, COUNT(*) AS repeticiones
FROM grades GROUP BY enrollment_id, evaluation_id HAVING COUNT(*) > 1;

-- Q052 | Detectar asistencias repetidas en la misma sesión y matrícula
SELECT attendance_session_id AS id_sesion, enrollment_id AS id_matricula, COUNT(*) AS repeticiones
FROM attendance_records GROUP BY attendance_session_id, enrollment_id HAVING COUNT(*) > 1;

-- Q053 | Detectar notas fuera de la escala o vinculadas a otro curso
SELECT g.id AS id_nota, g.enrollment_id AS id_matricula, g.evaluation_id AS id_evaluacion,
       g.score AS nota, e.course_offering_id AS curso_matricula, ev.course_offering_id AS curso_evaluacion
FROM grades g LEFT JOIN enrollments e ON e.id = g.enrollment_id
LEFT JOIN evaluations ev ON ev.id = g.evaluation_id
WHERE e.id IS NULL OR ev.id IS NULL OR e.course_offering_id <> ev.course_offering_id
   OR (g.score IS NOT NULL AND (g.score < 0 OR g.score > 20)) ORDER BY g.id;

-- Q054 | Detectar asistencias con estado inválido o pertenecientes a otro curso
SELECT ar.id AS id_asistencia, ar.status AS estado,
       e.course_offering_id AS curso_matricula, s.course_offering_id AS curso_sesion
FROM attendance_records ar LEFT JOIN enrollments e ON e.id = ar.enrollment_id
LEFT JOIN attendance_sessions s ON s.id = ar.attendance_session_id
WHERE e.id IS NULL OR s.id IS NULL OR e.course_offering_id <> s.course_offering_id
   OR ar.status NOT IN ('P', 'T', 'FI', 'FJ') ORDER BY ar.id;

-- Q055 | Detectar cursos sin esquema ordinario completo
SELECT co.id AS id_curso_abierto, COUNT(ev.id) AS criterios, COALESCE(SUM(ev.weight), 0) AS porcentaje_total
FROM course_offerings co LEFT JOIN evaluations ev ON ev.course_offering_id = co.id
     AND ev.is_active = 1 AND ev.is_gradable = 1 AND ev.type <> 'RECUPERACION'
GROUP BY co.id HAVING COUNT(ev.id) = 0 OR ABS(COALESCE(SUM(ev.weight), 0) - 100) >= 0.001
ORDER BY co.id;

-- Q056 | Detectar faltas justificadas sin motivo, documento o responsable
SELECT id AS id_asistencia, enrollment_id AS id_matricula, justified_by AS id_responsable
FROM attendance_records WHERE status = 'FJ'
AND (justification IS NULL OR TRIM(justification) = ''
     OR justification_document_number IS NULL OR TRIM(justification_document_number) = ''
     OR justified_by IS NULL OR justified_at IS NULL) ORDER BY id;

-- Q057 | Detectar más de una solicitud pendiente para un mismo curso
SELECT course_offering_id AS id_curso_abierto, COUNT(*) AS solicitudes_pendientes
FROM grading_extension_requests WHERE status = 'pendiente'
GROUP BY course_offering_id HAVING COUNT(*) > 1;
