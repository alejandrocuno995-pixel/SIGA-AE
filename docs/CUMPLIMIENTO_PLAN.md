# Cumplimiento del plan de trabajo

Revisión: 9 de diciembre de 2026. Base: proyecto aprobado y `Plan_de_Trabajo_SIGA_Asistencia_Evaluacion.pdf`, objetivos, módulos y cronograma. Se verificó la aplicación integrada y se completaron las funciones indicadas a continuación.

## Partes reunidas en Git

| Grupo | Integración |
| --- | --- |
| 1, Raúl | Configuración académica y matrícula, conservando sus cambios y corrigiendo integridad del historial y códigos de programas. |
| 2, Jhonathan y equipo | Seguridad, perfiles, reportes y base funcional. Se comparó con `Entregar-v1`: no había archivos de código exclusivos pendientes de incorporar. |
| 3, Johan | Su nueva entrega continúa pendiente en GitHub. La asistencia integrada parte de la base compartida y se completó según el plan. |
| 4 | Criterios y matriz adaptados a los usuarios, matrículas, evaluaciones y notas comunes. |

## Funciones comprobadas

| Requisito | Resultado y evidencia |
| --- | --- |
| Acceso seguro, tres perfiles, RBAC y cambio inicial de contraseña | Autenticación, bcrypt, limitación de intentos, CSRF y permisos. Pruebas de acceso y bloqueo de descargas directas cuando se revoca el permiso de reportes. |
| Programas, períodos, unidades con horas y créditos, docente, sección y turno | Mantenimientos de configuración académica disponibles; edición validada. |
| Matrícula individual y masiva | Selección de varios estudiantes activos; transacción completa, rechazo de duplicados y retiro que conserva el historial. |
| Sesiones y pase de lista | Fecha, número de sesión único por curso, tema, P/T/FI/FJ y botón Marcar todos presentes. Registro transaccional que rechaza matrículas de otro curso. |
| Justificaciones | Docente del curso y administrador pueden convertir FI a FJ con motivo y número de documento. Se conserva responsable y fecha. |
| FI y DPI | Servicio común calcula FI/sesiones y DPI cuando se supera 30 %, utilizado por consultas y documentos. |
| Evaluaciones | Capacidad, indicador, evaluación continua/final y recuperación; porcentajes decimales, matriz con actualización en vivo y validación 0 a 20. |
| Plazos de calificación | Administrador habilita/cierra el registro y define fechas inclusivas por curso. Tanto matriz como formulario individual verifican el plazo en el servidor. Las fechas vacías permiten una apertura sin restricción temporal explícita. |
| Histórico del estudiante | Consulta de sus matrículas por período y curso, incluidos retiros; sin acceso al historial de otros estudiantes. |
| Actas, boletas, Excel y CSV | Acta PDF, boleta individual por unidad y boleta de todos los cursos del período, asistencia Excel/CSV. Mismo cálculo académico. |
| Persistencia | Migraciones verificadas con conexión MySQL de XAMPP (MariaDB 10.4.32) y SQLite. Se conservaron los conteos al actualizar una copia de la base existente. Configuración recomendada MySQL en `.env.example`. |
| Pruebas funcionales y seguridad | 81 pruebas, 347 aserciones, tanto en SQLite como en MariaDB. Acceso HTTP real con los tres perfiles, descargas, rechazo 403/419 y carga local limitada. Ver `VERIFICACION_SISTEMA.md`. |

## Pendientes reales

1. Servidor público: aún no asignado. Quedan instalación remota, MySQL remoto, dominio/subdominio, HTTPS, copias de seguridad del servidor y prueba de capacidad en ese entorno.
2. Entrega nueva de Johan: revisarla cuando aparezca en GitHub y conservar las funciones actuales al incorporar mejoras.
3. Cierre documental: actualizar las capturas y descripciones de los manuales y del informe con esta revisión del código antes de la entrega definitiva.
4. Validación institucional final: confirmar encabezados y reglas del formato oficial con el docente; el sistema usa nota aprobatoria 13 y DPI superior a 30 % según la configuración del proyecto.

El cronograma menciona Laravel 10/11; el avance recibido utiliza Laravel 12 con PHP 8.2. Se conserva esa versión funcional, registrada en `composer.lock`. XAMPP incluye MariaDB, no Oracle MySQL; el flujo de GitHub Actions también comprueba MySQL 8.0.
