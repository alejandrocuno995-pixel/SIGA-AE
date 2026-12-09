# SIGA-AE

Sistema Integrado Web para el Control de Asistencia y Registro de Evaluaciones Académicas del IESTP Pedro P. Díaz, Arequipa.

Repositorio de trabajo de los cuatro grupos de EFSRT IV, turno nocturno. Aquí reunimos el código, las interfaces y la documentación para integrar una sola aplicación.

## Distribución del trabajo

| Grupo | Módulos asignados | Rama de trabajo |
| --- | --- | --- |
| Grupo 1 | Módulo 2 Configuración académica y matrícula | `grupo-1/modulo-2` |
| Grupo 2 | Módulo 1 Seguridad y acceso; módulo 5 Reportes académicos | `grupo-2/modulos-1-y-5` |
| Grupo 3 | Módulo 3 Asistencia | `grupo-3/modulo-3` |
| Grupo 4 | Módulo 4 Evaluaciones | `grupo-4/modulo-4` |

La rama `main` contiene la versión integrada. Cada grupo trabaja en su rama y presenta sus cambios mediante un pull request hacia `main`.

## Estado de la integración (9 de diciembre de 2026)

Se integraron la configuración académica y matrícula de Raúl, la creación de evaluaciones del avance actualizado de Jhonathan y los criterios y la matriz de calificaciones de Jack. Las notas alimentan el mismo cálculo usado por actas, boletas y consultas del estudiante.

La entrega nueva de Johan (grupo 3) sigue pendiente. El sistema conserva la asistencia que ya tenía la base de Jhonathan; esto no significa que se haya recibido el avance de Johan.

- Evaluaciones con capacidades, indicadores, porcentajes decimales, recuperación y cálculo en vivo.
- Matrículas con retiro que conserva notas y asistencia, y protección contra cambios que transfieran el historial a otro estudiante.
- Actas y boletas PDF, y exportación de asistencia a Excel y CSV.
- Seguimiento de requisitos y pendientes: [cumplimiento del plan](docs/CUMPLIMIENTO_PLAN.md).

## Base de la aplicación

La base es el avance de programación compartido por Jhonathan: Laravel 12, PHP 8.2 o superior, vistas Blade y SQLite. Ya incluye pantallas y flujos de los distintos módulos; cada grupo debe revisar su parte y completar o ajustar lo necesario. No hace falta volver a crear el proyecto.

Los estilos se sirven como CSS propio. Para ejecutar esta versión no se necesita Node.js, npm, Apache ni MySQL. Composer sí es necesario.

## Ejecutar por primera vez en Windows

Abrir PowerShell o la terminal de Visual Studio Code:

```powershell
git clone https://github.com/alejandrocuno995-pixel/SIGA-AE.git
cd SIGA-AE
composer install
Copy-Item .env.example .env
php artisan key:generate
New-Item -ItemType File -Path database/database.sqlite
php artisan migrate --seed
php artisan serve
```

Abrir http://127.0.0.1:8000. En las siguientes ejecuciones basta con `php artisan serve`. Si se usa otra carpeta de clonación, ajustar el comando `cd`.

Las migraciones y los datos de demostración se generan en la computadora de cada integrante. El archivo `.env` y la base SQLite local no se suben al repositorio.

### Cuentas de demostración

Estas cuentas pertenecen a los datos de prueba del proyecto:

| Perfil | Usuario | Contraseña |
| --- | --- | --- |
| Administrador | `admin` | `admin123` |
| Docente | `ctorres` | `docente123` |
| Estudiante | `2026002` | `estudiante123` |

## Actualizar una instalación existente

Primero guardar los cambios locales y hacer una copia de seguridad de la base de datos. En la rama integrada:

```powershell
git switch main
git pull --ff-only origin main
composer install
php artisan migrate
php artisan optimize:clear
php artisan serve
```

La actualización usa migraciones adicionales. No se debe recrear ni sembrar una base que ya contiene información real.

## Cómo participar

1. Pedir al responsable del repositorio una invitación usando el nombre de usuario de GitHub y aceptarla.
2. Clonar el repositorio y seguir la instalación anterior.
3. Leer [la guía para subir avances](CONTRIBUTING.md) y cambiar a la rama del grupo.
4. Subir los archivos modificados y abrir un pull request hacia `main`.
5. Integrar después de revisar el cambio y comprobar que las pruebas pasan.

## Organización de archivos

| Carpeta | Contenido |
| --- | --- |
| `app/Http/Controllers` | Controladores de administración, docentes, estudiantes y reportes |
| `app/Models` | Modelos compartidos |
| `app/Services` | Cálculos y reglas académicas |
| `resources/views` | Interfaces en Blade |
| `public` | Estilos, scripts e imágenes de la aplicación |
| `routes/web.php` | Rutas de la aplicación |
| `database/migrations` | Cambios de estructura de la base de datos |
| `database/seeders` | Datos de demostración |
| `tests` | Pruebas del sistema |
| `docs/grupos` | Alcance y registro de avances de cada grupo |
| `docs/interfaces` | Diseños de referencia |

## Documentación del equipo

- [Guía para subir cambios](CONTRIBUTING.md)
- [Criterios de integración](docs/INTEGRACION.md)
- [Grupo 1](docs/grupos/grupo-1/README.md)
- [Grupo 2](docs/grupos/grupo-2/README.md)
- [Grupo 3](docs/grupos/grupo-3/README.md)
- [Grupo 4](docs/grupos/grupo-4/README.md)
- [Guía original de la aplicación](docs/GUIA_APLICACION.md)

## Comprobar cambios

```powershell
php artisan test
```

Las pruebas usan una base SQLite en memoria, separada de los datos de trabajo. GitHub Actions también ejecuta las pruebas al subir cambios o abrir un pull request.
