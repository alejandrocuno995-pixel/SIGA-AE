# Integración del módulo 4

El trabajo se revisa y versiona en GitHub. La rama `integracion/modulos-disponibles` reúne las funciones del grupo 4 con los modelos, permisos y reportes de la aplicación.

## Archivos activos

- [Rutas de criterios y matriz](../../../routes/modulo4.php).
- [Controlador de criterios](../../../app/Http/Controllers/CriterioEvaluacionController.php).
- [Controlador de calificaciones](../../../app/Http/Controllers/CalificacionController.php).
- [Modelo de evaluaciones](../../../app/Models/Evaluation.php).
- [Cálculo de promedios](../../../app/Services/CalculoPromedioService.php).
- [Reglas académicas compartidas](../../../app/Services/AcademicService.php).
- [Matriz interactiva](../../../public/js/grade-matrix.js).
- [Pruebas de integración](../../../tests/Feature/ModuleFourIntegrationTest.php).

La migración `2026_12_09_120000_extend_evaluations_for_module_four.php` amplía la tabla compartida `evaluations`. Las notas se guardan en `grades` y se vinculan con `enrollments`; las actas, boletas y consultas utilizan los mismos registros y cálculos.

## Funcionamiento

Administradores y docentes autorizados acceden a los criterios y a la matriz desde Evaluaciones. Los criterios ordinarios activos y calificables deben sumar 100 % para producir nota final. La recuperación tiene peso 0 y solo mejora la nota final ordinaria completa. La condición DPI prevalece.

La matriz valida notas de 0 a 20 con hasta dos decimales y guarda por AJAX. Un criterio con notas se desactiva para conservar su historial. La aprobación se toma de `config/institution.php` y actualmente utiliza 13. Confirmar con el docente las reglas institucionales definitivas de evaluación y recuperación.

## Verificación

Ejecutar `php artisan test`. La integración pasó 67 pruebas con 268 verificaciones. El historial Git permite identificar los aportes y las adaptaciones efectuadas.
