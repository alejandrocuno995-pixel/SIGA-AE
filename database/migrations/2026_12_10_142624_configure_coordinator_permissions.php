
<?php

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::transaction(function () {
            $permissions = [
                ['estudiantes.consultar', 'Consultar estudiantes', 'Consultar estudiantes de los programas asignados.', 11],
                ['docentes.consultar', 'Consultar docentes', 'Consultar docentes vinculados a los programas asignados.', 12],
                ['programas.consultar', 'Consultar programas', 'Consultar programas de estudio asignados.', 13],
                ['modulos.gestionar', 'Gestionar módulos', 'Registrar y modificar módulos.', 14],
                ['itinerarios.gestionar', 'Gestionar itinerarios', 'Registrar y modificar itinerarios.', 15],
                ['periodos.consultar', 'Consultar períodos', 'Consultar períodos académicos.', 16],
                ['carga_horaria.gestionar', 'Gestionar carga horaria', 'Registrar y modificar carga horaria.', 22],
                ['carga_docente.gestionar', 'Gestionar carga docente', 'Registrar y modificar asignaciones de carga docente.', 31],
                ['asistencia_estudiantes.gestionar', 'Gestionar asistencia de estudiantes', 'Registrar y modificar asistencia de estudiantes.', 32],
                ['evaluaciones.gestionar', 'Gestionar evaluaciones', 'Registrar y modificar evaluaciones.', 33],
                ['boleta_notas.gestionar', 'Gestionar boleta de notas', 'Registrar y modificar boletas de notas.', 34],
                ['acta_consolidada.gestionar', 'Gestionar acta consolidada', 'Registrar y modificar actas consolidadas.', 35],
                ['perfil.modificar', 'Modificar perfil', 'Modificar el perfil propio.', 41],
            ];

            foreach ($permissions as [$slug, $name, $description, $order]) {
                Permission::updateOrCreate(
                    ['slug' => $slug],
                    [
                        'name' => $name,
                        'description' => $description,
                        'sort_order' => $order,
                    ]
                );
            }

            $coordinator = Role::where('slug', 'coordinador')->firstOrFail();

            $permissionIds = Permission::whereIn(
                'slug',
                array_column($permissions, 0)
            )->pluck('id')->all();

            // El Coordinador recibe únicamente los permisos de su matriz.
            $coordinator->permissions()->sync($permissionIds);
        });
    }

    public function down(): void
    {
        // No eliminar permisos automáticamente para evitar afectar
        // permisos que pudieran estar siendo utilizados por otros roles.
    }
};
