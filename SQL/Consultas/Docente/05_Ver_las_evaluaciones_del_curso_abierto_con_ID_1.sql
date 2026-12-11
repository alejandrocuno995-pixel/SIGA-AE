-- Ver las evaluaciones del curso abierto con ID 1
-- Perfil: Docente.

SELECT id, name, type, weight, is_active
FROM siga_ae_presentacion.evaluations
WHERE course_offering_id = 1;
