-- Ver los diez últimos cambios de plazo
-- Perfil: Administrador.

SELECT id, user_id, action, previous_ends_on, ends_on, reason
FROM siga_ae_presentacion.grading_deadline_events
ORDER BY id DESC
LIMIT 10;
