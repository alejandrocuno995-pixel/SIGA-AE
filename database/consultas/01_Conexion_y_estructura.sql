-- SIGA-AE: Conexión y tablas
-- Consultas sencillas de lectura.
USE siga_ae_validacion;

-- Q001 | Ver qué motor de base de datos se está usando
SELECT VERSION();

-- Q002 | Ver el nombre de la base seleccionada
SELECT DATABASE();

-- Q003 | Ver todas las tablas
SHOW TABLES;

-- Q004 | Ver las columnas de la tabla de usuarios
DESCRIBE users;
