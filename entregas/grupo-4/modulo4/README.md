# SIGA-AE — Módulo 4: Criterios de Evaluación y Calificaciones

## Instalación (dentro del proyecto Laravel del equipo)
1. Copiar las carpetas `app/`, `database/`, `resources/`, `routes/modulo4.php`, `tests/` a la raíz del proyecto.
2. En `routes/web.php` agregar: `require __DIR__.'/modulo4.php';`
3. Ejecutar `php artisan migrate` (requiere que ya existan las tablas
   `carga_lectiva`, `matricula`, `docente`, `estudiante` de los demás módulos).
4. Pruebas: `php artisan test --filter=CalculoPromedioServiceTest`

## Dependencias con otros módulos (acordar con el equipo)
- Modelos: `CargaLectiva`, `Matricula`, `Docente`, `Estudiante`
  - `CargaLectiva`: relaciones `unidadDidactica`, `seccion`, `turno`; campo `id_docente`.
  - `Matricula`: relación `estudiante`; campos `id_carga`, `id_estudiante`.
- `User`: relación `docente()` (hasOne) y método `hasRole('administrador')`.
- Middleware `role:administrador,docente` (Módulo 1) y vista `layouts.app` (Bootstrap 5).
