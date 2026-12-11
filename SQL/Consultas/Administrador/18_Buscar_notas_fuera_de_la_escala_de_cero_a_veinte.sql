-- Buscar notas fuera de la escala de cero a veinte
-- Perfil: Administrador.

SELECT id, score
FROM siga_ae_presentacion.grades
WHERE score < 0 OR score > 20;
