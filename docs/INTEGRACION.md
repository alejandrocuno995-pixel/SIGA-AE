# Integración de los módulos

La versión de `main` debe poder instalarse, ejecutarse y probarse. Los avances de cada grupo se integran mediante pull requests revisados por el responsable del repositorio.

## Archivos que requieren coordinación

- `routes/web.php`: conservar las rutas de los demás módulos y evitar nombres repetidos.
- `resources/views/layouts` y `resources/views/partials`: coordinar cambios en el menú, cabecera y diseño común.
- `app/Models` y `database/migrations`: acordar relaciones, claves y nombres antes de cambiar tablas compartidas.
- `app/Services/AcademicService.php`: coordinar fórmulas, estados y reglas comunes a asistencia, evaluaciones y reportes.
- `composer.json` y `composer.lock`: declarar dependencias nuevas y subir ambos archivos cuando corresponda.

## Revisión de un avance

- [ ] El pull request indica el grupo y el módulo.
- [ ] La rama incluye los cambios recientes de `main` y no presenta conflictos.
- [ ] La instalación funciona con las dependencias declaradas.
- [ ] Las rutas abren y respetan el perfil de acceso.
- [ ] Las migraciones se ejecutan sin borrar información existente.
- [ ] Las pruebas pasan y se explica cómo se comprobó el flujo modificado.
- [ ] El README del grupo registra avances y pendientes.
- [ ] Las pantallas compartidas conservan un diseño coherente.

## Acceso de los compañeros

El repositorio es privado. Cada representante debe enviar su nombre de usuario de GitHub al responsable. El responsable entra a **Settings → Collaborators → Add people**, invita a esa cuenta y el compañero acepta la invitación. Compartir solamente el enlace no concede acceso.

## Secuencia de trabajo

Revisar primero los cambios de autenticación y configuración académica que afecten a los demás. Integrar asistencia y evaluaciones conservando las relaciones comunes. Finalmente comprobar actas, boletas y exportaciones con los datos de los cuatro módulos.

No ejecutar `migrate:fresh` ni restablecer una base con trabajo que se necesita conservar. Para cambios nuevos de estructura, usar migraciones adicionales.
