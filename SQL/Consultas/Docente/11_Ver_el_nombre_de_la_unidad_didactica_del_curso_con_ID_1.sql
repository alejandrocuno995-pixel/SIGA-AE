-- Ver el nombre de la unidad didactica del curso con ID 1
-- Perfil: Docente.

SELECT course_offerings.id, courses.name, course_offerings.section
FROM siga_ae_presentacion.course_offerings
JOIN siga_ae_presentacion.courses ON course_offerings.course_id = courses.id
WHERE course_offerings.id = 1;
