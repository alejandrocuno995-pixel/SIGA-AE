<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RoleController extends Controller
{
    public function index(Request $request): View
    {
        $roles = Role::whereIn('name', Role::systemNames())->orderBy('id')->get();
        $selected = $roles->firstWhere('id', (int) $request->query('rol')) ?? $roles->first();
        $capabilities = match ($selected?->name) {
            Role::ADMIN => ['Administrar cuentas y configuración académica', 'Gestionar matrículas y cargas lectivas',
                'Consultar asistencia y justificar faltas', 'Gestionar evaluaciones y calificaciones',
                'Establecer plazos y resolver ampliaciones', 'Generar reportes académicos'],
            Role::TEACHER => ['Consultar sus cursos asignados', 'Registrar asistencia de sus cursos',
                'Justificar faltas documentadas de sus estudiantes', 'Registrar notas durante el plazo habilitado',
                'Ampliar un día o solicitar más días al administrador', 'Generar reportes de sus cursos'],
            default => ['Consultar sus propias asistencias', 'Consultar sus propias calificaciones', 'Descargar su boleta de notas'],
        };

        return view('admin.roles.index', compact('roles', 'selected', 'capabilities'));
    }
}
