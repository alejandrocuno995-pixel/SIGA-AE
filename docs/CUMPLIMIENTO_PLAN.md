# Revisión del sistema contra el plan de trabajo

Fecha: 9 de diciembre de 2026. Referencia: `Plan_de_Trabajo_SIGA_Asistencia_Evaluacion.pdf`, objetivos, módulos 1 a 5 y cronograma. Este registro distingue funciones comprobadas de entregas todavía pendientes; no equivale a declarar el proyecto terminado.

## Partes reunidas

| Entrega | Estado |
| --- | --- |
| Base de Jhonathan y grupo 2: acceso y reportes | Incorporada; se agregó la creación de evaluaciones del avance actualizado. |
| Raúl, grupo 1: configuración académica y matrícula | Incorporada, con correcciones para conservar historial y validar códigos. |
| Grupo 4: evaluaciones | Criterios, matriz y cálculo adaptados e incorporados a la aplicación; cambios trazables en el historial Git. |
| Johan, grupo 3: asistencia | Su nueva entrega sigue pendiente. La asistencia que funciona actualmente procede de la base de Jhonathan. |

## Funciones y evidencias

| Requisito del plan | Situación en la versión integrada | Evidencia |
| --- | --- | --- |
| Autenticación, tres perfiles, permisos y primer cambio de contraseña | Implementado en la base y conservado en la integración. | Rutas, middleware y pruebas de acceso. |
| Programas, períodos, unidades con horas y créditos, carga docente, sección y turno | Gestión disponible; se integraron los formularios de Raúl. | `AcademicController`, migración de horas/créditos y pantallas de configuración. |
| Matrícula e integridad del historial | Alta, edición protegida y retiro; el retiro conserva notas y asistencias. | `AcademicIntegrityTest`. La carga masiva de alumnos citada en los actores del plan queda por completar/validar. |
| Sesiones y asistencia P, T, FI y FJ | Disponible en la base, con pase de lista y marcado de presentes. | Controlador docente y pruebas de asistencia. Pendiente comparar con la entrega de Johan. |
| Faltas, alertas y DPI | Cálculo común de FI/sesiones y DPI cuando supera 30 %. | `AcademicService`, consultas y reportes. |
| Justificación documentada de FI | El docente puede justificar con un texto de sustento. | Pendiente campo separado de número de documento y flujo de justificación del administrador para completar lo descrito en el plan; revisar primero el aporte de Johan. |
| Capacidades, indicadores, continua, final y pesos configurables | Implementados sobre las tablas compartidas. | Criterios, formulario de agregar evaluación y pruebas de integración. |
| Matriz dinámica, 0 a 20 y redondeo | Implementado con validación JavaScript y servidor, guardado AJAX y cálculo en vivo. | `grade-matrix.js`, `GuardarNotasRequest`, pruebas de cálculo y matriz. |
| Recuperación y promedio común | Integrados con consultas, actas y boletas. | `CalculoPromedioService` y `AcademicService`. Confirmar con el docente la regla institucional exacta de recuperación. |
| Notas en períodos habilitados | Acceso por docente y curso disponible. | Pendiente definir y aplicar fechas de apertura/cierre de ingreso de notas. |
| Actas y boletas PDF con DomPDF | Generación disponible y conectada a las notas integradas. | Controladores de reportes y pruebas de descarga PDF. El formato oficial requiere visto bueno del docente. |
| Excel o CSV de asistencia | Ambas exportaciones disponibles. | Servicio XLSX y rutas de exportación. |
| Laravel, Blade y GitHub | Aplicación única con Laravel 12, PHP 8.2 y CSS propio. | Composer, rutas comunes e historial de los grupos. El cronograma cita Laravel 10/11 como referencia; confirmar aceptación de la versión utilizada. |
| Persistencia MySQL y esquema aprobado | Migraciones preparadas para los controladores de Laravel; ejecución y actualización comprobadas en SQLite. | Pendiente validar la versión final en MySQL y contrastar el esquema real con el diagrama y diccionario aprobados. No se declara validada la 3FN por esta integración. |
| Pruebas funcionales y seguridad | 67 pruebas automatizadas pasan, con 268 verificaciones. | `php artisan test`; incluye permisos, manipulación de identificadores, notas y conservación de historial. No sustituye pruebas de estrés o auditoría completa. |
| Despliegue público HTTPS | Pendiente servidor, credenciales y publicación. | GitHub almacena el código; no publica la aplicación por sí solo. |
| Manuales y dossier final | Guía de instalación y funcionamiento en el repositorio. | Pendiente cerrar manual técnico y manuales por perfil con capturas de la versión final integrada. |

## Orden para cerrar los pendientes

1. Recibir y revisar la entrega de Johan contra la asistencia actual; integrar sus mejoras sobre las mismas matrículas y usuarios.
2. Completar justificaciones y fechas habilitadas, y validar la necesidad de matrícula masiva con el docente.
3. Confirmar reglas institucionales y formato de reportes; contrastar el esquema con el modelo y diccionario.
4. Validar instalación y actualización en MySQL, ejecutar el flujo completo y registrar las pruebas de aceptación y estrés.
5. Publicar en el servidor asignado con HTTPS y cerrar los manuales y el informe con evidencias reales.

Antes de continuar, cada grupo debe actualizar su rama con la versión de `main` y coordinar los cambios de modelos, rutas y servicios comunes para evitar crear aplicaciones separadas.
