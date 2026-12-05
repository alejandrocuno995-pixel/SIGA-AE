<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Listado de cuentas con búsqueda y filtros.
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
     * Formulario de registro de usuario.
     */
    public function create(): View
    {
        return view('admin.users.create', [
            'roles' => Role::orderBy('name')->get(),
            'user' => new User(['status' => User::STATUS_ACTIVE, 'must_change_password' => true]),
        ]);
    }

    /**
     * Registra una nueva cuenta de acceso.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules(), $this->messages(), $this->attributes());

        $user = User::create([
            'username' => $validated['username'],
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'status' => $validated['status'],
            'must_change_password' => $request->boolean('must_change_password'),
        ]);

        $user->roles()->sync($validated['roles']);

        return redirect()
            ->route('admin.users.index')
            ->with('status', "El usuario {$user->username} se registró correctamente.");
    }

    /**
     * Formulario de edición de usuario.
     */
    public function edit(User $user): View
    {
        return view('admin.users.edit', [
            'user' => $user->load('roles'),
            'roles' => Role::orderBy('name')->get(),
        ]);
    }

    /**
     * Actualiza los datos de una cuenta.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate(
            $this->rules($user),
            $this->messages(),
            $this->attributes()
        );

        $user->update([
            'username' => $validated['username'],
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
            'status' => $validated['status'],
            'must_change_password' => $request->boolean('must_change_password'),
        ]);

        $user->roles()->sync($validated['roles']);

        return redirect()
            ->route('admin.users.index')
            ->with('status', "El usuario {$user->username} se actualizó correctamente.");
    }

    /**
     * @return array<string, mixed>
     */
    protected function rules(?User $user = null): array
    {
        $passwordRules = $user
            ? ['nullable', Password::min(8)]
            : ['required', Password::min(8)];

        return [
            'first_name' => ['required', 'string', 'max:80'],
            'last_name' => ['required', 'string', 'max:80'],
            'username' => [
                'required', 'string', 'max:30', 'alpha_dash',
                Rule::unique('users', 'username')->ignore($user?->id),
            ],
            'email' => [
                'required', 'string', 'email', 'max:120',
                Rule::unique('users', 'email')->ignore($user?->id),
            ],
            'roles' => ['required', 'array', 'min:1'],
            'roles.*' => ['integer', 'exists:roles,id'],
            'status' => ['required', Rule::in([User::STATUS_ACTIVE, User::STATUS_BLOCKED])],
            'password' => $passwordRules,
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function messages(): array
    {
        return [
            'roles.required' => 'Debes asignar al menos un rol al usuario.',
            'username.alpha_dash' => 'El usuario solo puede contener letras, números, guiones y guiones bajos.',
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function attributes(): array
    {
        return [
            'first_name' => 'nombres',
            'last_name' => 'apellidos',
            'username' => 'usuario',
            'email' => 'correo electrónico',
            'roles' => 'roles asignados',
            'status' => 'estado',
            'password' => 'contraseña temporal',
        ];
    }
}
