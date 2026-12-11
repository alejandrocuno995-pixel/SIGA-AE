-- Buscar estados de asistencia no reconocidos
-- Perfil: Administrador.

SELECT id, status
FROM siga_ae_presentacion.attendance_records
WHERE status NOT IN ('P', 'T', 'FI', 'FJ');
