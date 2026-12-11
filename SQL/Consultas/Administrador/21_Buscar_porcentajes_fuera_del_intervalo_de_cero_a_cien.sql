-- Buscar porcentajes fuera del intervalo de cero a cien
-- Perfil: Administrador.

SELECT id, name, weight
FROM siga_ae_presentacion.evaluations
WHERE weight < 0 OR weight > 100;
