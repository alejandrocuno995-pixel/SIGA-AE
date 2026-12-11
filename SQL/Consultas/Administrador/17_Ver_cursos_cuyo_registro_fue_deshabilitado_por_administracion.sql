-- Ver cursos cuyo registro fue deshabilitado por administración
-- Perfil: Administrador.

SELECT id, course_id, grading_ends_on
FROM siga_ae_presentacion.course_offerings
WHERE grading_enabled = 0;
