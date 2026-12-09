# Grupo 3 · Asistencia

Entrega integrada: commits `b7c3a2b` y `86d5228` de `grupo-3/modulo-3`, conservados en el historial Git.

Se incorporaron estilos, navegación y las pantallas Sesiones, Pase de lista, Justificaciones, Consulta individual y Consolidado. La integración conecta la presentación con `Teacher/AttendanceController`, las matrículas y sesiones comunes y `AcademicService`. Los datos de ejemplo de las interfaces se sustituyeron por consultas de la base.

El formulario guarda estados P/T/FI/FJ y marca todos presentes. Las justificaciones usan el controlador compartido `AttendanceJustificationController`, con motivo, número de documento y adjunto opcional privado. No se mantiene una segunda aplicación de asistencia.

Pruebas: `GroupThreeIntegrationTest`, `PlanCompletionTest` y `ScreensTest`. Resultados completos en `docs/VERIFICACION_SISTEMA.md`. Para continuar el desarrollo, actualizar la rama con `main` y conservar las validaciones de pertenencia al curso y las transacciones de guardado.
