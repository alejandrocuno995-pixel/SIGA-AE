# Integración de evaluaciones del grupo 4

La implementación activa está en `app/Http/Controllers/CriterioEvaluacionController.php`, `CalificacionController.php`, `app/Services/CalculoPromedioService.php`, `resources/views/criterios`, `resources/views/calificaciones` y `routes/modulo4.php`.

Utiliza `CourseOffering`, `Enrollment`, `Evaluation` y `Grade`; las notas alimentan consultas, actas y boletas mediante `AcademicService`. Las migraciones amplían esas tablas compartidas. La entrega inicial se conserva en el historial Git; no debe ejecutarse como una segunda aplicación.

La matriz, porcentajes, recuperación, integridad y plazos se verifican en `ModuleFourIntegrationTest` y `PlanCompletionTest`. Consultar `docs/VERIFICACION_SISTEMA.md` para los resultados de la revisión completa.
