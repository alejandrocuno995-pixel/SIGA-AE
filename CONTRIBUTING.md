# Cómo subir los avances

Trabajamos sobre una sola aplicación. Cada grupo modifica los archivos de su módulo dentro de la estructura Laravel y mantiene su documentación en `docs/grupos`.

## 1. Cambiar a la rama del grupo

Después de clonar, actualizar las referencias y cambiar a la rama asignada. Ejemplo del grupo 2:

```powershell
git fetch origin
git switch grupo-2/modulos-1-y-5
git pull --ff-only
```

Los otros grupos usan `grupo-1/modulo-2`, `grupo-3/modulo-3` o `grupo-4/modulo-4`. Si Git indica que una rama no existe localmente, usar `git switch --track origin/NOMBRE-DE-RAMA`.

## 2. Traer la versión integrada

Antes de empezar un avance, con los cambios anteriores ya guardados en un commit:

```powershell
git fetch origin
git merge origin/main
```

Si aparece un conflicto, resolver los archivos señalados y coordinar con el grupo que los modificó. No reemplazar una carpeta completa para evitar el conflicto.

## 3. Trabajar y comprobar

- Modificar controladores, vistas, modelos y pruebas que correspondan al módulo.
- Registrar el avance y lo pendiente en el README del grupo.
- Para cambiar la base de datos, agregar una migración nueva; coordinar antes de modificar tablas compartidas.
- Ejecutar `php artisan test` y probar la pantalla o el flujo modificado.
- No subir `.env`, bases de datos locales, carpetas `vendor` o `node_modules`, archivos comprimidos ni credenciales personales.

## 4. Guardar y subir

```powershell
git status
git add .
git diff --cached --stat
git commit -m "Grupo 2: agregar descarga de boleta"
git pull --no-rebase origin grupo-2/modulos-1-y-5
git push origin grupo-2/modulos-1-y-5
```

Cambiar el número de grupo, la rama y el mensaje según el avance. Revisar `git status` y los archivos preparados antes del commit. Si el `pull` muestra conflictos, resolverlos antes del `push`; no usar `--force`.

## 5. Solicitar la integración

En GitHub, abrir **Pull requests → New pull request**. Elegir `main` como base y la rama del grupo como comparación. Completar la plantilla con los cambios, cómo se probaron y lo que sigue pendiente. El responsable de integración revisa y combina el pull request cuando esté listo.

Como las ramas de los grupos se seguirán usando, conservarlas después de integrar. Antes del próximo avance, volver a traer los cambios de `main`.

## Si el grupo ya tiene código en otra carpeta

Clonar primero este repositorio y cambiar a la rama del grupo. Comparar ambos avances y trasladar únicamente los archivos del módulo que se necesitan. Ajustar las rutas y dependencias compartidas. No subir otro proyecto Laravel completo dentro de una carpeta del grupo.

## Documentos y evidencias

Guardar capturas o documentos breves dentro de `docs/grupos/grupo-N`. Mantener los diseños editables en `docs/interfaces`. Usar nombres claros y actualizar el README del grupo con los archivos que entregan.
