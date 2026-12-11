<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Program;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Listado de usuarios con búsqueda y filtros.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('buscar'));
        $roleSlug = $request->query('rol');
        $status = $request->query('estado');

        $users = User::query()
            ->select('users.*')
            ->with('roles')
            ->leftJoin('role_user', 'role_user.user_id', '=', 'users.id')
            ->leftJoin('roles', 'roles.id', '=', 'role_user.role_id')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('users.username', 'like', "%{$search}%")
                        ->orWhere('users.first_name', 'like', "%{$search}%")
                        ->orWhere('users.last_name', 'like', "%{$search}%")
                        ->orWhere('users.email', 'like', "%{$search}%");
                });
            })
            ->when($roleSlug, fn ($query) => $query->whereHas(
                'roles',
                fn ($q) => $q->where('slug', $roleSlug)
            ))
            ->when($status, fn ($query) => $query->where('users.status', $status))
            ->orderBy('roles.id')
            ->orderBy('users.username')
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'roles' => Role::orderBy('name')->get(),
            'search' => $search,
            'roleSlug' => $roleSlug,
            'status' => $status,
        ]);
    }

    /**
     * Formulario para crear usuarios.
     */
    public function create(): View
    {
        return view('admin.users.create', [
            'roles' => Role::orderBy('name')->get(),
            'programs' => Program::orderBy('name')->get(),
            'coordinatorRoleId' => Role::where('slug', 'coordinador')->value('id'),
            'user' => new User([
                'status' => User::STATUS_ACTIVE,
                'must_change_password' => true,
            ]),
        ]);
    }

    /**
     * Registrar un usuario.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            $this->rules(),
            $this->messages(),
            $this->attributes()
        );

        $user = DB::transaction(function () use ($request, $validated) {

            $newUser = User::create([
                'username' => $validated['username'],
                'first_name' => $validated['first_name'],
                'last_name' => $validated['last_name'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'status' => $validated['status'],
                'must_change_password' => $request->boolean('must_change_password'),
            ]);

            $newUser->roles()->sync($validated['roles']);

            if ($this->hasCoordinatorRole($validated['roles'])) {
                $newUser->programs()->sync($validated['programs'] ?? []);
            }

            return $newUser;
        });

        return redirect()
            ->route('admin.users.index')
            ->with('status', "El usuario {$user->username} se registró correctamente.");
    }

    /**
     * Formulario para editar usuarios.
     */
    public function edit(User $user): View
    {
        return view('admin.users.edit', [
            'user' => $user->load(['roles', 'programs']),
            'roles' => Role::orderBy('name')->get(),
            'programs' => Program::orderBy('name')->get(),
            'coordinatorRoleId' => Role::where('slug', 'coordinador')->value('id'),
        ]);
    }

    /**
     * Actualizar un usuario.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate(
            $this->rules($user),
            $this->messages(),
            $this->attributes()
        );

        DB::transaction(function () use ($request, $user, $validated) {

            $user->update([
                'username' => $validated['username'],
                'first_name' => $validated['first_name'],
                'last_name' => $validated['last_name'],
                'email' => $validated['email'],
                'status' => $validated['status'],
                'must_change_password' => $request->boolean('must_change_password'),
            ]);

            $user->roles()->sync($validated['roles']);

            if ($this->hasCoordinatorRole($validated['roles'])) {
                $user->programs()->sync($validated['programs'] ?? []);
            } else {
                $user->programs()->detach();
            }
        });

        return redirect()
            ->route('admin.users.index')
            ->with('status', "El usuario {$user->username} se actualizó correctamente.");
    }

    /**
     * Comprobar si está asignado el rol Coordinador.
     */
    protected function hasCoordinatorRole(array $roleIds): bool
    {
        $coordinatorRoleId = Role::where('slug', 'coordinador')->value('id');

        return $coordinatorRoleId !== null
            && in_array(
                (int) $coordinatorRoleId,
                array_map('intval', $roleIds),
                true
            );
    }

    /**
     * Reglas de validación.
     */
    protected function rules(?User $user = null): array
    {
        $passwordRules = $user
            ? ['nullable', Password::min(8)]
            : ['required', Password::min(8)];

        return [
            'first_name' => [
                'required',
                'string',
                'max:80',
            ],

            'last_name' => [
                'required',
                'string',
                'max:80',
            ],

            'username' => [
                'required',
                'string',
                'max:30',
                'alpha_dash',
                Rule::unique('users', 'username')->ignore($user?->id),
            ],

            'email' => [
                'required',
                'string',
                'email',
                'max:120',
                Rule::unique('users', 'email')->ignore($user?->id),
            ],

            'roles' => [
                'required',
                'array',
                'min:1',
            ],

            'roles.*' => [
                'integer',
                'exists:roles,id',
            ],

            'programs' => [
                'nullable',
                'array',
            ],

            'programs.*' => [
                'integer',
                'exists:programs,id',
            ],

            'status' => [
                'required',
                Rule::in([
                    User::STATUS_ACTIVE,
                    User::STATUS_BLOCKED,
                ]),
            ],

            'password' => $passwordRules,
        ];
    }

    /**
     * Mensajes personalizados.
     */
    protected function messages(): array
    {
        return [
            'roles.required' => 'Debes asignar al menos un rol al usuario.',

            'roles.min' => 'Debes seleccionar al menos un rol.',

            'username.alpha_dash' => 'El usuario solo puede contener letras, números, guiones y guiones bajos.',

            'programs.*.exists' => 'Uno de los programas seleccionados no es válido.',
        ];
    }

    /**
     * Nombres de atributos.
     */
    protected function attributes(): array
    {
        return [
            'first_name' => 'nombres',
            'last_name' => 'apellidos',
            'username' => 'usuario',
            'email' => 'correo electrónico',
            'roles' => 'roles asignados',
            'programs' => 'programas asignados',
            'status' => 'estado',
            'password' => 'contraseña temporal',
        ];
    }
}
