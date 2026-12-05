<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    /**
     * Roles del sistema y permisos configurables desde "Roles y permisos".
     */
    public function run(): void
    {
        $roles = [
            [Role::ADMIN, 'admin', 'Acceso total al sistema y a la información académica.'],
            [Role::TEACHER, 'docente', 'Gestiona la asistencia y las calificaciones de sus cursos.'],
            [Role::STUDENT, 'estudiante', 'Consulta su información académica y su boleta de notas.'],
        ];

        foreach ($roles as [$name, $slug, $description]) {
            Role::updateOrCreate(['slug' => $slug], [
                'name' => $name,
                'description' => $description,
            ]);
        }

        $permissions = [
            [Permission::CONSULT_COURSES, 'Consultar mis cursos', 'Ver las unidades didácticas asignadas al docente.', 1],
            [Permission::REGISTER_ATTENDANCE, 'Registrar asistencia', 'Registrar la asistencia de las sesiones de clase.', 2],
            [Permission::JUSTIFY_ABSENCES, 'Justificar faltas', 'Convertir una falta injustificada en justificada.', 3],
            [Permission::REGISTER_GRADES, 'Registrar calificaciones', 'Registrar las notas de las evaluaciones del curso.', 4],
            [Permission::GENERATE_REPORTS, 'Generar reportes de mis cursos', 'Consultar y descargar los reportes de sus cursos.', 5],
            [Permission::MANAGE_USERS, 'Administrar usuarios', 'Crear, editar y bloquear cuentas de acceso.', 6],
        ];

        foreach ($permissions as [$slug, $name, $description, $order]) {
            Permission::updateOrCreate(['slug' => $slug], [
                'name' => $name,
                'description' => $description,
                'sort_order' => $order,
            ]);
        }

        $admin = Role::where('slug', 'admin')->firstOrFail();
        $teacher = Role::where('slug', 'docente')->firstOrFail();
        $student = Role::where('slug', 'estudiante')->firstOrFail();

        $admin->permissions()->sync(Permission::pluck('id'));

        $teacher->permissions()->sync(
            Permission::whereIn('slug', [
                Permission::CONSULT_COURSES,
                Permission::REGISTER_ATTENDANCE,
                Permission::JUSTIFY_ABSENCES,
                Permission::REGISTER_GRADES,
                Permission::GENERATE_REPORTS,
            ])->pluck('id')
        );

        $student->permissions()->sync([]);
    }
}
