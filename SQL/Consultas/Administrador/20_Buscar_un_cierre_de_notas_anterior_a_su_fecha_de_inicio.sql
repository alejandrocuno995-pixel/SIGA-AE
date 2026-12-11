-- Buscar un cierre de notas anterior a su fecha de inicio
-- Perfil: Administrador.

SELECT id, grading_starts_on, grading_ends_on
FROM siga_ae_presentacion.course_offerings
WHERE grading_ends_on < grading_starts_on;
