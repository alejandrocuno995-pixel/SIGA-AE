@php
    $selectedRoles = collect(old('roles', $user->roles->pluck('id')->all()))
        ->map(fn ($id) => (int) $id)
        ->all();

    $protectAdmin = $isEdit && $user->id === auth()->id() && $user->isAdmin();
    $currentStatus = old('status', $user->status ?? 'activo');
@endphp

<div class="card">
    <div class="card-body">
        <h2 class="card-title">Información del usuario</h2>

        <form method="POST"
              action="{{ $isEdit ? route('admin.users.update', $user) : route('admin.users.store') }}"
              novalidate>
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div class="form-grid">
                <div class="field">
                    <label class="field-label" for="first_name">Nombres</label>
                    <input id="first_name" name="first_name" type="text" class="input"
                           value="{{ old('first_name', $user->first_name) }}" placeholder="Nombres">
                    @error('first_name') <p class="error-text">{{ $message }}</p> @enderror
                </div>

                <div class="field">
                    <label class="field-label" for="last_name">Apellidos</label>
                    <input id="last_name" name="last_name" type="text" class="input"
                           value="{{ old('last_name', $user->last_name) }}" placeholder="Apellidos">
                    @error('last_name') <p class="error-text">{{ $message }}</p> @enderror
                </div>

                <div class="field">
                    <label class="field-label" for="username">Usuario</label>
                    <input id="username" name="username" type="text" class="input"
                           value="{{ old('username', $user->username) }}" placeholder="Nombre de usuario">
                    @error('username') <p class="error-text">{{ $message }}</p> @enderror
                </div>

                <div class="field">
                    <label class="field-label" for="academic_code">Código académico</label>
                    <input id="academic_code" name="academic_code" type="text" class="input" maxlength="30"
                           value="{{ old('academic_code', $user->academic_code) }}" placeholder="Código institucional, si está asignado">
                    <p class="hint">Es independiente del usuario de acceso. No se admiten códigos repetidos.</p>
                    @error('academic_code') <p class="error-text">{{ $message }}</p> @enderror
                </div>

                <div class="field">
                    <label class="field-label" for="email">Correo electrónico</label>
                    <input id="email" name="email" type="email" class="input"
                           value="{{ old('email', $user->email) }}" placeholder="correo@example.com">
                    @error('email') <p class="error-text">{{ $message }}</p> @enderror
                </div>

                <div class="field">
                    <label class="field-label" for="user-role">Perfil</label>
                    <select id="user-role" name="roles[]" class="select" required @disabled($protectAdmin)>
                        <option value="">Seleccionar perfil</option>
                        @foreach ($roles as $role)
                            <option value="{{ $role->id }}" @selected(in_array($role->id, $selectedRoles))>{{ $role->name }}</option>
                        @endforeach
                    </select>
                    @if ($protectAdmin)<input type="hidden" name="roles[]" value="{{ $roles->firstWhere('name', 'Administrador')->id }}">@endif
                    <p class="hint">Cada cuenta utiliza un perfil académico definido.</p>
                    @error('roles') <p class="error-text">{{ $message }}</p> @enderror
                </div>

                <div class="field">
                    <label class="field-label" for="status">Estado</label>
                    <select id="status" name="status" class="select" @disabled($protectAdmin)>
                        <option value="activo" @selected($currentStatus === 'activo')>Activo</option>
                        <option value="bloqueado" @selected($currentStatus === 'bloqueado')>Bloqueado</option>
                    </select>
                    @if ($protectAdmin)<input type="hidden" name="status" value="activo"><p class="hint">Tu cuenta mantiene el acceso de administrador activo.</p>@endif
                    @error('status') <p class="error-text">{{ $message }}</p> @enderror
                </div>

                @unless ($isEdit)
                    <div class="field">
                        <label class="field-label" for="password">Contraseña temporal</label>
                        <input id="password" name="password" type="password" class="input"
                               placeholder="••••••••" autocomplete="new-password">
                        @error('password') <p class="error-text">{{ $message }}</p> @enderror
                    </div>

                    <div class="field">
                        <label class="checkbox-row">
                            <input type="checkbox" name="must_change_password" value="1"
                                   @checked(old('must_change_password', true))>
                            <span>Cambiar contraseña en el primer ingreso</span>
                        </label>
                    </div>
                @else
                    <div class="field field-full">
                        <label class="checkbox-row">
                            <input type="checkbox" name="must_change_password" value="1"
                                   @checked(old('must_change_password', $user->must_change_password))>
                            <span>Solicitar cambio de contraseña al próximo ingreso</span>
                        </label>
                    </div>
                @endunless
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    {{ $isEdit ? 'Guardar cambios' : 'Crear usuario' }}
                </button>

                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
