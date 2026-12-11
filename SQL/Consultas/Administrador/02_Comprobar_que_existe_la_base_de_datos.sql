-- Comprobar que existe la base de datos
-- Perfil: Administrador.

SELECT SCHEMA_NAME AS base_de_datos
FROM information_schema.SCHEMATA
WHERE SCHEMA_NAME = 'siga_ae_presentacion';
