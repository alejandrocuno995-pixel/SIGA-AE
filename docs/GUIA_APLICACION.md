# Guía de la aplicación SIGA-AE

Instalación, requisitos, cuentas de demostración y actualización: consultar el [README](../README.md). Fuente de trabajo: este repositorio GitHub.

## Administrador

1. Crear o editar usuarios y asignar roles. Los usuarios nuevos cambian su contraseña inicial al ingresar.
2. Configurar períodos, programas y unidades didácticas con horas y créditos.
3. Abrir los cursos con período, docente, semestre, sección y turno.
4. Registrar matrículas individuales o utilizar **Matrícula masiva**. Seleccionar estudiantes activos sin matrícula previa en el curso. Un conflicto rechaza el lote completo.
5. Retirar estudiantes cuando corresponda; se conservan sus notas y asistencias.
6. En **Configuración académica → Plazos de registro de notas**, abrir/cerrar el registro y definir el intervalo de fechas por curso. Las fechas son inclusivas; vacías permiten apertura sin límite temporal.
7. En **Asistencia → Justificar faltas**, elegir la FI, ingresar motivo y número de documento, y guardar.
8. Consultar evaluaciones y generar reportes. En **Roles y permisos**, controlar las acciones permitidas al docente.

## Docente

1. Consultar sus cursos y elegir el curso en **Asistencia**.
2. Abrir una sesión indicando fecha, número sin repetir y tema. Marcar P/T/FI/FJ o **Marcar todos presentes**, y guardar.
3. Para documentar una falta, completar motivo y número de documento en **Justificaciones** o **Faltas injustificadas por justificar**. La pantalla de justificación permite adjuntar opcionalmente PDF, JPG o PNG de hasta 5 MB, guardado de forma privada.
4. En **Evaluaciones**, utilizar **Agregar evaluación** y redistribuir los porcentajes existentes para sumar 100 %.
5. Utilizar **Configurar criterios y recuperación** para capacidades, indicadores y criterios calificables.
6. Registrar notas en **Matriz de calificaciones** (0 a 20, hasta dos decimales), comprobar los promedios y pulsar **Guardar calificaciones**. El cálculo en pantalla no guarda por sí solo. El servidor rechaza el registro fuera del plazo habilitado.
7. Emitir actas PDF y exportar asistencia a Excel o CSV desde **Reportes**.

## Estudiante

1. Consultar resumen, notas y asistencia con su cuenta.
2. Elegir período y unidad didáctica para revisar su historial, incluidas matrículas retiradas.
3. En **Mi boleta**, seleccionar el período y descargar el PDF con todos sus cursos y el detalle de sus evaluaciones.
4. Los promedios usan las ponderaciones configuradas. Se aprueba con nota final 13 o superior, excepto DPI cuando FI supera 30 %. La recuperación solo mejora una nota final completa.

## Base de datos y entorno

La conexión recomendada es MySQL. XAMPP proporciona PHP y MariaDB. En la revisión local se utilizó una instancia aislada en el puerto 3308 para no modificar otros proyectos; cada instalación debe colocar sus propios datos en `.env` y ejecutar las migraciones. SQLite permanece disponible como alternativa de desarrollo.

La aplicación funciona con `php artisan serve` o con Apache apuntando exclusivamente a `public/`. No abrir el directorio raíz del proyecto como sitio web. Las instrucciones de producción quedan condicionadas al servidor que asigne la institución.

## Aportes y estado

Se reúnen los cambios de los cuatro grupos sobre las mismas tablas y servicios. Se integró el avance del grupo 3: sesiones, pase de lista, justificación, consulta individual y consolidado trabajan con datos reales. Los resultados y límites están en [verificación](VERIFICACION_SISTEMA.md) y [cumplimiento del plan](CUMPLIMIENTO_PLAN.md).
