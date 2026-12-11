-- Ver el plazo de notas del curso con ID 1
-- Perfil: Docente.

SELECT id, grading_enabled, grading_starts_on, grading_ends_on
FROM siga_ae_presentacion.course_offerings
WHERE id = 1;
