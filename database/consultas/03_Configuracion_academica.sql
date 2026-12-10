-- SIGA-AE: Programas, períodos y cursos
-- Consultas sencillas de lectura.
USE siga_ae_validacion;

-- Q009 | Ver los programas de estudios
SELECT id, code, name FROM programs;

-- Q010 | Ver los períodos académicos
SELECT id, name, starts_on, ends_on, is_current FROM periods;

-- Q011 | Ver las unidades didácticas
SELECT id, code, name, total_hours, credits FROM courses;

-- Q012 | Ver los cursos abiertos
SELECT id, course_id, teacher_id, period_id, section, turn FROM course_offerings;
