-- SIGA-AE | Conexión y estructura de la base
-- Base real: siga_ae_validacion. Consultas de lectura para MariaDB.
-- Ejecute el archivo completo o incluya las variables SET al copiar una consulta.
USE siga_ae_validacion;

-- Q001 | Comprobar el motor, el puerto y la base seleccionada
SELECT VERSION() AS motor_y_version, @@port AS puerto, DATABASE() AS base_actual, CURRENT_USER() AS cuenta_de_conexion;

-- Q002 | Mostrar todas las tablas, incluidas las de soporte de Laravel
SHOW TABLES;

-- Q003 | Consultar las columnas y tipos de las tablas
SELECT TABLE_NAME AS tabla, ORDINAL_POSITION AS posicion, COLUMN_NAME AS campo,
       COLUMN_TYPE AS tipo, IS_NULLABLE AS admite_nulo, COLUMN_DEFAULT AS valor_predeterminado,
       COLUMN_KEY AS clave, EXTRA AS propiedad
FROM information_schema.COLUMNS
WHERE TABLE_SCHEMA = DATABASE()
ORDER BY TABLE_NAME, ORDINAL_POSITION;

-- Q004 | Consultar las claves foráneas
SELECT TABLE_NAME AS tabla, COLUMN_NAME AS campo, CONSTRAINT_NAME AS restriccion,
       REFERENCED_TABLE_NAME AS tabla_referenciada, REFERENCED_COLUMN_NAME AS campo_referenciado
FROM information_schema.KEY_COLUMN_USAGE
WHERE TABLE_SCHEMA = DATABASE() AND REFERENCED_TABLE_NAME IS NOT NULL
ORDER BY TABLE_NAME, COLUMN_NAME;

-- Q005 | Consultar los índices y las restricciones de unicidad
SELECT TABLE_NAME AS tabla, INDEX_NAME AS indice, NON_UNIQUE AS permite_repetidos,
       GROUP_CONCAT(COLUMN_NAME ORDER BY SEQ_IN_INDEX SEPARATOR ', ') AS campos
FROM information_schema.STATISTICS
WHERE TABLE_SCHEMA = DATABASE()
GROUP BY TABLE_NAME, INDEX_NAME, NON_UNIQUE
ORDER BY TABLE_NAME, INDEX_NAME;

-- Q006 | Contar los registros principales con cantidades exactas
SELECT 'users' AS tabla, COUNT(*) AS registros FROM users
UNION ALL SELECT 'course_offerings', COUNT(*) FROM course_offerings
UNION ALL SELECT 'enrollments', COUNT(*) FROM enrollments
UNION ALL SELECT 'attendance_sessions', COUNT(*) FROM attendance_sessions
UNION ALL SELECT 'attendance_records', COUNT(*) FROM attendance_records
UNION ALL SELECT 'evaluations', COUNT(*) FROM evaluations
UNION ALL SELECT 'grades', COUNT(*) FROM grades
UNION ALL SELECT 'grading_extension_requests', COUNT(*) FROM grading_extension_requests
UNION ALL SELECT 'grading_deadline_events', COUNT(*) FROM grading_deadline_events;

-- Q007 | Ver las migraciones aplicadas
SELECT id, migration AS migracion, batch AS lote FROM migrations ORDER BY id;
