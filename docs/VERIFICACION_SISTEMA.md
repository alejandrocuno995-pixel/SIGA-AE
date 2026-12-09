# Verificación del sistema integrado

Fecha: 9 de diciembre de 2026. Código: rama integrada publicada en este repositorio; consultar el historial Git de esta revisión. Datos de demostración, sin modificar las bases de otros proyectos.

## Pruebas automáticas

| Entorno | Resultado |
| --- | --- |
| PHP 8.2.12 y SQLite en memoria | 87 pruebas correctas, 418 aserciones; 37,39 segundos. |
| PHP 8.2.12 y conexión MySQL a MariaDB 10.4.32 de XAMPP | 87 pruebas correctas, 418 aserciones; 58,94 segundos. Base aislada de pruebas. |
| Actualización de una copia de la base SQLite existente | Conserva 8 usuarios, 5 matrículas, 15 notas, 80 asistencias y 3 evaluaciones. Las migraciones agregan columnas, sin recrear la base existente. |
| Instalación nueva en MariaDB | Migraciones completas y datos de demostración cargados correctamente. |

Se verificaron autenticación y permisos, matrícula y retiro, duplicados, justificación documentada, cierre por fechas, notas 0–20, ponderaciones y recuperación, matrículas ajenas, consulta histórica y boleta con cursos que tienen evaluaciones diferentes. También se corrigió una prueba antigua que asumía identificadores 1 y 2, incompatibles con la secuencia de autoincremento de MySQL al ejecutar varias pruebas.

## Flujo HTTP real

Tres perfiles ingresaron y abrieron sus pantallas: administrador (4 rutas), docente (7) y estudiante (3). Se descargaron y comprobaron PDF de acta, PDF de boleta de período, Excel y CSV de asistencia. La sesión de estudiante obtuvo 403 al intentar entrar a configuración y una solicitud sin token CSRF válido obtuvo 419. Un texto con apariencia de inyección SQL se rechazó como credencial.

Para repetir las comprobaciones en una instalación local con datos de demostración:

```powershell
python tools/verificar_http.py --base-url http://127.0.0.1:8000 --requests 60 --output verificacion-http.json
```

El script solicita las contraseñas sin mostrarlas; las cuentas requeridas son las del README. También acepta variables de entorno `SIGA_QA_ADMIN`, `SIGA_QA_CTORRES` y `SIGA_QA_2026002` para una ejecución automatizada. Nunca subir contraseñas ni resultados con información personal real.

## Carga local limitada

60 solicitudes de pantallas dinámicas, concurrencia 4, cero errores HTTP, duración 34,570 segundos, mediana 2,242 segundos y percentil 95 de 2,708 segundos. Servidor de desarrollo de PHP en Windows, conexión MariaDB local. La cola de un solo proceso afecta estos tiempos; este resultado no determina la capacidad de un servidor de producción ni reemplaza la prueba de estrés tras el despliegue.

## Pendientes externos

No hay servidor asignado: publicación, HTTPS y capacidad en producción quedan pendientes. La entrega del grupo 3 quedó integrada; sus pantallas consultan la base y sus formularios guardan mediante los controladores comunes. Las pruebas de GitHub Actions se ejecutan para SQLite y MySQL 8.0 en cada publicación de las ramas configuradas.

## Integración nueva del grupo 3

Los commits `b7c3a2b` y `86d5228` aportan navegación y presentación de asistencia. En la integración se reemplazaron valores de ejemplo y validaciones sin persistencia por consultas y acciones reales. El consolidado calcula sus totales con los estudiantes del curso, la consulta individual muestra su historial y la justificación conserva motivo y documento. El archivo opcional se valida en el servidor y se guarda fuera de `public/`; su descarga exige autorización. Las pruebas cubren archivos no permitidos, tamaño máximo, identificación ajena y cursos sin estudiantes o sin docente asignado.
