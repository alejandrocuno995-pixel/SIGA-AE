<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RoleController extends Controller
{
    /**
     * "Roles y permisos": permisos configurables por rol.
     */
    public function index(Request $request): View
    {
        $roles = Role::with('permissions')->orderBy('id')->get();

        $selected = $roles->firstWhere('id', (int) $request->query('rol'))
            ?? $roles->firstWhere('slug', 'docente')
            ?? $roles->first();

        return view('admin.roles.index', [
            'roles' => $roles,
            'selected' => $selected,
            'permissions' => Permission::orderBy('sort_order')->get(),
        ]);
    }

    /**
     * Guarda los permisos marcados para un rol.
     */
    public function updatePermissions(Request $request, Role $role): RedirectResponse
    {
        $validated = $request->validate([
            'permissions' => ['array'],
            'permissions.*' => ['integer', 'exists:permissions,id'],
        ]);

        $role->permissions()->sync($validated['permissions'] ?? []);

        return redirect()
            ->route('admin.roles.index', ['rol' => $role->id])
            ->with('status', "Los permisos del rol {$role->name} se actualizaron correctamente.");
    }

    /**
     * Crea un rol nuevo.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:40', Rule::unique('roles', 'name')],
            'description' => ['nullable', 'string', 'max:160'],
        ], [], [
            'name' => 'nombre del rol',
            'description' => 'descripción',
        ]);

        $role = Role::create([
            'name' => $validated['name'],
            'slug' => str()->slug($validated['name']),
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()
            ->route('admin.roles.index', ['rol' => $role->id])
            ->with('status', "El rol {$role->name} se creó correctamente.");
    }
}
