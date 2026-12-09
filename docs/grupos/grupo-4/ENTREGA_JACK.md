# Entrega del grupo 4

Se recibió el módulo de criterios de evaluación y calificaciones compartido por Jack en `SIGA-modulo4.zip`. Los archivos originales están en [entregas/grupo-4/modulo4](../../../entregas/grupo-4/modulo4), sin modificar su contenido.

## Estado de integración

La entrega está disponible para revisión. Todavía no está conectada a la aplicación principal.

Antes de integrarla hay que resolver estas diferencias:

- Usa `CargaLectiva`, `Matricula`, `Docente` y `Estudiante`; la aplicación actual usa `CourseOffering`, `Enrollment` y `User`.
- Sus migraciones dependen de las tablas `carga_lectiva`, `matricula`, `docente` y `estudiante`, que no existen en la base actual. También contienen sentencias `ALTER TABLE ... ADD CONSTRAINT` que requieren adaptación para SQLite.
- Sus rutas y comprobaciones usan los roles `administrador` y `docente`; la aplicación compara los nombres `Administrador`, `Docente` y `Estudiante`.
- Las vistas requieren Bootstrap, mientras que la aplicación tiene estilos propios.
- El cálculo considera aprobado desde 11; la configuración actual del equipo usa 13. Hay que acordar y unificar esa regla.

La carpeta de entrega conserva las migraciones y rutas separadas de las que ejecuta Laravel, para que recibir el código no altere la aplicación que ya funciona.

## Archivos recibidos

16 archivos: modelos, controladores, solicitudes de validación, servicio de promedios, migraciones, vistas Blade, rutas, pruebas y README de instalación.

SHA-256 del ZIP recibido: `6dfb4ffbc8729cc767df9c58e19e8651de7017785bab9769d6ced0671f72132d`.
