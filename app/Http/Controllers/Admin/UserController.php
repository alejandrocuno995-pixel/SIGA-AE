<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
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
                    $q->where('users.username', 'like', "%{$search}%")->orWhere('users.academic_code', 'like', "%{$search}%")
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
            'roles' => Role::whereIn('name', Role::systemNames())->orderBy('id')->get(),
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
            'roles' => Role::whereIn('name', Role::systemNames())->orderBy('id')->get(),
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
            'academic_code' => $validated['academic_code'] ?? null,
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
            'roles' => Role::whereIn('name', Role::systemNames())->orderBy('id')->get(),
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

        DB::transaction(function () use ($user, $request, $validated) {
            $administrators = User::where('status', User::STATUS_ACTIVE)
                ->whereHas('roles', fn ($q) => $q->where('name', Role::ADMIN))->lockForUpdate()->get();
            $locked = User::whereKey($user->id)->lockForUpdate()->firstOrFail();
            $adminId = Role::where('name', Role::ADMIN)->value('id');
            $removesAdministration = $validated['status'] !== User::STATUS_ACTIVE
                || ! in_array((int) $adminId, array_map('intval', $validated['roles']), true);
            if ($locked->isAdmin() && $removesAdministration
                && ($locked->id === $request->user()->id || ($locked->isActive() && $administrators->count() <= 1))) {
                throw ValidationException::withMessages(['roles' => 'Debes conservar tu acceso de administrador. El sistema requiere al menos un administrador activo.']);
            }
            $locked->update([
                'username' => $validated['username'],
                'academic_code' => $validated['academic_code'] ?? null,
                'first_name' => $validated['first_name'],
                'last_name' => $validated['last_name'],
                'email' => $validated['email'],
                'status' => $validated['status'],
                'must_change_password' => $request->boolean('must_change_password'),
            ]);

            $locked->roles()->sync($validated['roles']);
        });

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
            'academic_code' => ['nullable', 'string', 'max:30', 'alpha_dash', Rule::unique('users', 'academic_code')->ignore($user?->id)],
            'roles' => ['required', 'array', 'size:1'],
            'roles.*' => ['required', 'integer', Rule::exists('roles', 'id')->whereIn('name', Role::systemNames())],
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
            'roles.required' => 'Selecciona el perfil del usuario.',
            'roles.size' => 'Selecciona un único perfil: Administrador, Docente o Estudiante.',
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
            'academic_code' => 'código académico',
            'email' => 'correo electrónico',
            'roles' => 'roles asignados',
            'status' => 'estado',
            'password' => 'contraseña temporal',
        ];
    }
}
