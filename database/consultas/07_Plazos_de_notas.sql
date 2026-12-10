-- SIGA-AE | Plazos, ampliaciones y responsables
-- Base real: siga_ae_validacion. Consultas de lectura para MariaDB.
-- Ejecute el archivo completo o incluya las variables SET al copiar una consulta.
USE siga_ae_validacion;

-- Ajuste estos filtros según el curso, usuario o período que desea consultar.
SET @id_curso = 1;
SET @hoy_peru = DATE(UTC_TIMESTAMP() - INTERVAL 5 HOUR);

-- Q040 | Consultar si el registro de notas está abierto según la fecha de Perú
SELECT co.id AS id_curso_abierto, c.name AS unidad_didactica, @hoy_peru AS fecha_actual_peru,
       co.grading_starts_on AS desde_fecha, co.grading_ends_on AS hasta_fecha,
       co.grading_admin_ends_on AS cierre_autorizado, co.grading_enabled AS habilitado,
       CASE WHEN co.grading_enabled = 1
                  AND (co.grading_starts_on IS NULL OR @hoy_peru >= co.grading_starts_on)
                  AND (co.grading_ends_on IS NULL OR @hoy_peru <= co.grading_ends_on)
            THEN 'Abierto' ELSE 'Cerrado' END AS estado_registro
FROM course_offerings co JOIN courses c ON c.id = co.course_id ORDER BY co.id;

-- Q041 | Consultar la disponibilidad del día adicional del docente
SELECT id AS id_curso_abierto, grading_admin_ends_on AS cierre_autorizado,
       DATE_ADD(grading_admin_ends_on, INTERVAL 1 DAY) AS fecha_con_dia_adicional,
       grading_teacher_extended_at AS dia_adicional_utilizado_el,
       CASE WHEN grading_enabled = 1 AND grading_admin_ends_on IS NOT NULL
                  AND grading_ends_on = grading_admin_ends_on
                  AND grading_teacher_extended_at IS NULL
                  AND DATE_ADD(grading_admin_ends_on, INTERVAL 1 DAY) >= @hoy_peru
            THEN 'Disponible' ELSE 'No disponible' END AS dia_adicional
FROM course_offerings WHERE id = @id_curso;

-- Q042 | Consultar solicitudes pendientes de todos los cursos
SELECT gr.id AS id_solicitud, c.name AS unidad_didactica,
       CONCAT_WS(' ', d.first_name, d.last_name) AS docente,
       gr.base_ends_on AS cierre_al_solicitar, gr.requested_ends_on AS fecha_solicitada,
       gr.reason AS motivo, gr.created_at AS fecha_solicitud
FROM grading_extension_requests gr JOIN course_offerings co ON co.id = gr.course_offering_id
JOIN courses c ON c.id = co.course_id JOIN users d ON d.id = gr.teacher_id
WHERE gr.status = 'pendiente' ORDER BY gr.created_at, gr.id;

-- Q043 | Consultar el estado y la respuesta de las solicitudes del curso
SELECT gr.id AS id_solicitud, gr.requested_ends_on AS fecha_solicitada, gr.status AS estado,
       gr.reason AS motivo, gr.admin_comment AS respuesta,
       CONCAT_WS(' ', u.first_name, u.last_name) AS atendido_por, gr.resolved_at AS fecha_atencion
FROM grading_extension_requests gr LEFT JOIN users u ON u.id = gr.resolved_by
WHERE gr.course_offering_id = @id_curso ORDER BY gr.id DESC;

-- Q044 | Consultar el historial de cambios de plazo del curso
SELECT h.id, h.created_at AS fecha_cambio, CONCAT_WS(' ', u.first_name, u.last_name) AS responsable,
       h.action AS accion, h.previous_starts_on AS inicio_anterior, h.starts_on AS nuevo_inicio,
       h.previous_ends_on AS cierre_anterior, h.ends_on AS nuevo_cierre,
       h.was_enabled AS habilitado_antes, h.is_enabled AS habilitado_despues, h.reason AS motivo
FROM grading_deadline_events h LEFT JOIN users u ON u.id = h.user_id
WHERE h.course_offering_id = @id_curso ORDER BY h.id DESC;
