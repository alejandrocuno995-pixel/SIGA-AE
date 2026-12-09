# SIGA-AE · Sistema de Gestión Académica

Sistema de **registro de notas y asistencias** para el Instituto de Educación Superior
Público Pedro P. Díaz, desarrollado en **Laravel 12 con Blade** a partir de las
17 interfaces del documento *Grupo 2: Interfaces*.

- **Sistema:** SIGA-AE · Control de Asistencia y Evaluaciones Académicas
- **Programa:** Desarrollo de Sistemas de Información
- **Período de demostración:** 2026-II

---

## 1. Requisitos

| Herramienta | Versión |
|---|---|
| PHP | 8.2 o superior (extensiones `pdo_sqlite`, `mbstring`, `dom`, `zip`, `fileinfo`) |
| Composer | 2.x |
| Node.js / npm | **No se necesita** (los estilos son CSS propio, sin compilación) |

Funciona con XAMPP, Laragon o el servidor embebido de PHP.

## 2. Instalación

Los datos de demostración se cargan solo en una base nueva. Antes de actualizar una instalación con información, respaldar su base y usar únicamente `php artisan migrate`.

```bash
# 1. Dependencias
composer install

# 2. Configuración
cp .env.example .env
php artisan key:generate

# 3. Base de datos (SQLite por defecto, no requiere configuración)
php artisan migrate --seed

# 4. Servidor
php artisan serve
```

Abrir **http://127.0.0.1:8000**

### Ejecutar en Visual Studio Code

1. **Archivo → Abrir carpeta…** y seleccionar la carpeta **`siga-ae`** (no la carpeta padre).
2. Aceptar las **extensiones recomendadas** que VS Code sugiere al abrir el proyecto
   (Intelephense, Laravel Blade, PHP Debug).
3. Presionar **`Ctrl + Shift + B`** (o *Terminal → Ejecutar tarea… → **Iniciar SIGA-AE***).
   Se abre la terminal integrada con el servidor corriendo.
4. Entrar a **http://127.0.0.1:8000**.

Tareas ya configuradas en `.vscode/tasks.json`:

| Tarea | Atajo / uso |
|---|---|
| **Iniciar SIGA-AE** | `Ctrl + Shift + B` — levanta el servidor en el puerto 8000 |
| Actualizar estructura | `php artisan migrate` |
| Ejecutar pruebas | `php artisan test` |
| Limpiar cachés | `php artisan optimize:clear` |

Alternativas equivalentes:

- Terminal integrada (`Ctrl + ñ` o *Ver → Terminal*): `php artisan serve`
- Doble clic en **`iniciar.bat`** (abre el navegador automáticamente)

> No hace falta iniciar Apache ni MySQL desde XAMPP: el sistema usa el servidor
> embebido de PHP y SQLite. Solo se necesita **PHP 8.2+ en el PATH** (XAMPP ya lo
> instala en `C:\xampp\php`).

### Usar MySQL (XAMPP) en lugar de SQLite

1. Crear la base de datos `siga_ae` en phpMyAdmin.
2. En `.env` comentar `DB_CONNECTION=sqlite` y descomentar el bloque de MySQL:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=siga_ae
   DB_USERNAME=root
   DB_PASSWORD=
   ```
3. Ejecutar `php artisan migrate --seed`.

## 3. Cuentas de demostración

| Rol | Usuario | Contraseña |
|---|---|---|
| Administrador (Coordinación académica) | `admin` | `admin123` |
| Docente (Carla Torres) | `ctorres` | `docente123` |
| Estudiante (Diego Ramos) | `2026002` | `estudiante123` |

También se puede ingresar con el **correo** institucional (`admin@example.com`, etc.).

Otros estudiantes disponibles: `2026001` (Ana Vargas), `2026003` (Lucía Mamani),
`2026004` (Luis Quispe), `2026005` (María Flores, **bloqueada** a propósito para
demostrar el mensaje de cuenta bloqueada).

## 4. Las 17 interfaces

| # | Interfaz | Ruta | Archivo principal |
|---|---|---|---|
| 1 | Inicio de sesión | `GET /login` | `resources/views/auth/login.blade.php` |
| 2 | Credenciales incorrectas | `POST /login` (error) | `auth/login.blade.php` + `LoginController` |
| 3 | Cambio de contraseña inicial | `/cambiar-contrasena` | `auth/change-password.blade.php` |
| 4 | Inicio del administrador | `/admin` | `admin/dashboard.blade.php` |
| 5 | Inicio del docente | `/docente` | `teacher/dashboard.blade.php` |
| 6 | Inicio del estudiante | `/estudiante` | `student/dashboard.blade.php` |
| 7 | Perfil personal | `/perfil` | `profile/edit.blade.php` |
| 8 | Gestión de usuarios | `/admin/usuarios` | `admin/users/index.blade.php` |
| 9 | Registro de usuario | `/admin/usuarios/crear` | `admin/users/create.blade.php` |
| 10 | Edición de usuario | `/admin/usuarios/{id}/editar` | `admin/users/edit.blade.php` |
| 11 | Roles y permisos | `/admin/roles` | `admin/roles/index.blade.php` |
| 12 | Centro de reportes · administrador | `/admin/reportes` | `admin/reports/index.blade.php` |
| 13 | Centro de reportes · docente | `/docente/reportes` | `teacher/reports/index.blade.php` |
| 14 | Vista previa del acta | `/reportes/acta/{curso}` | `reports/acta-preview.blade.php` |
| 15 | Acta consolidada (documento) | `/reportes/acta/{curso}/pdf` | `documents/acta.blade.php` |
| 16 | Boleta individual de notas | `/reportes/boleta/{matricula}` · `/estudiante/boleta` | `documents/boleta.blade.php` |
| 17 | Reporte de asistencia | `/reportes/asistencia/{curso}` | `reports/attendance.blade.php` |

> **Para ver la interfaz 3** (cambio de contraseña inicial): crear un usuario en
> *Usuarios → Nuevo usuario* dejando marcada la casilla **“Cambiar contraseña en el
> primer ingreso”**, cerrar sesión e ingresar con esa cuenta.

### Pantallas de operación (no están en el mockup, pero el menú las requiere)

| Pantalla | Ruta |
|---|---|
| Configuración académica (períodos, cursos, secciones, matrículas) | `/admin/configuracion` |
| Asistencia (consolidado del administrador) | `/admin/asistencia` |
| Evaluaciones (avance de calificaciones) | `/admin/evaluaciones` |
| Registro de asistencia (docente) | `/docente/asistencia` |
| Registro de calificaciones (docente) | `/docente/evaluaciones` |
| Mi asistencia / Mis notas (estudiante) | `/estudiante/asistencia` · `/estudiante/notas` |

## 5. Reglas académicas implementadas

Centralizadas en `app/Services/AcademicService.php`:

- **Promedio ponderado:** `Σ (nota × peso) / Σ pesos`, con dos decimales.
  Pesos por defecto: Parcial 1 = 30 %, Parcial 2 = 40 %, Final = 30 %.
- **Nota final:** promedio redondeado al entero (escala 0 – 20).
- **Condición:**
  - `DPI` cuando las faltas injustificadas superan el **30 %** de las sesiones.
  - `Aprobado` si la nota final es **≥ 13**.
  - `Desaprobado` en caso contrario.
- **Asistencia:** estados `P` (presente), `T` (tardanza), `FI` (falta injustificada) y
  `FJ` (falta justificada). El porcentaje de faltas es `FI / total de sesiones × 100`.

Los datos de demostración reproducen exactamente las cifras del documento:
5 estudiantes, 3 aprobados, 1 desaprobado y 1 DPI (Luis Quispe, 31.25 % de faltas).

## 6. Estructura del proyecto

```
app/
├── Http/Controllers/
│   ├── Admin/          Panel del administrador (usuarios, roles, configuración, reportes)
│   ├── Teacher/        Panel del docente (asistencia, calificaciones, reportes)
│   ├── Student/        Panel del estudiante (asistencia, notas, boleta)
│   ├── Reports/        Acta, boleta y reporte de asistencia (PDF / Excel / CSV)
│   └── Auth/           Inicio de sesión y cambio de contraseña inicial
├── Http/Middleware/    role, permission, password.change
├── Models/             User, Role, Permission, Period, Program, Course, CourseOffering,
│                       Enrollment, Evaluation, Grade, AttendanceSession, AttendanceRecord
├── Services/           AcademicService (reglas de notas y asistencia)
└── Support/            XlsxExport (generador de .xlsx sin dependencias)

resources/views/
├── layouts/            app (sidebar), guest (login), documento
├── partials/           sidebar, topbar, flash, paginación
├── admin/ teacher/ student/ reports/ documents/ auth/ profile/
└── public/css/app.css  Diseño completo (monocromático, sin frameworks)

database/
├── migrations/         11 tablas del sistema
└── seeders/            Roles y permisos, usuarios y datos académicos 2026-II
```

## 7. Autorización

- **Roles:** Administrador, Docente, Estudiante.
- **Permisos configurables** (pantalla 11): consultar cursos, registrar asistencia,
  justificar faltas, registrar calificaciones, generar reportes de mis cursos,
  administrar usuarios.
- El administrador tiene acceso total; el docente solo a sus cursos asignados; el
  estudiante solo a su propia información. Todo se valida en el servidor
  (`EnsureRole`, `EnsurePermission`, `AuthorizesReports`), no solo en la vista.

## 8. Documentos y exportaciones

- **PDF** de acta y boleta con `barryvdh/laravel-dompdf` (A4, listo para imprimir).
- **Excel (.xlsx)** generado con `App\Support\XlsxExport` (ZipArchive + OOXML, sin
  dependencias externas) y **CSV** con BOM UTF-8 para conservar las tildes.

## 9. Pruebas

```bash
php artisan test
```

41 pruebas automatizadas: autenticación, redirección por rol, pantallas de cada rol,
control de acceso, registro de asistencia y notas, permisos, usuarios, exportaciones
y descarga de PDF.

## 10. Notas

- Idioma de la aplicación: español (`APP_LOCALE=es`, mensajes en `lang/es/`).
- Zona horaria: `America/Lima`.
- El bloque de “Cuentas de demostración” del inicio de sesión se puede quitar
  eliminando el `<div class="auth-demo">` de `resources/views/auth/login.blade.php`.
- No hay compilación de assets: los archivos están en `public/css/app.css` y
  `public/js/app.js`.
