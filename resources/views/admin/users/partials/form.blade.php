
@php
    $selectedRoles = collect(old('roles', $user->roles->pluck('id')->all()))
        ->map(fn ($id) => (int) $id)
        ->all();

    $selectedPrograms = collect(old(
        'programs',
        $user->exists ? $user->programs->pluck('id')->all() : []
    ))->map(fn ($id) => (int) $id)->all();

    $currentStatus = old('status', $user->status ?? 'activo');

    $isCoordinatorSelected = in_array((int) $coordinatorRoleId, $selectedRoles);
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
                    <label class="field-label" for="email">Correo electrónico</label>
                    <input id="email" name="email" type="email" class="input"
                           value="{{ old('email', $user->email) }}" placeholder="correo@example.com">
                    @error('email') <p class="error-text">{{ $message }}</p> @enderror
                </div>

                <div class="field">
                    <label class="field-label">Roles asignados</label>

                    <details class="dd" data-summary>
                        <summary>
                            <span data-dd-value data-empty="Seleccionar roles">Seleccionar roles</span>
                        </summary>

                        <div class="dd-panel">
                            @foreach ($roles as $role)
                                <label class="checkbox-row">
                                    <input type="checkbox"
                                           name="roles[]"
                                           value="{{ $role->id }}"
                                           data-label="{{ $role->name }}"
                                           class="role-checkbox"
                                           @checked(in_array($role->id, $selectedRoles))>
                                    <span>{{ $role->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </details>

                    <p class="hint">Puedes asignar uno o varios roles.</p>
                    @error('roles') <p class="error-text">{{ $message }}</p> @enderror
                </div>

                <div class="field">
                    <label class="field-label" for="status">Estado</label>
                    <select id="status" name="status" class="select">
                        <option value="activo" @selected($currentStatus === 'activo')>Activo</option>
                        <option value="bloqueado" @selected($currentStatus === 'bloqueado')>Bloqueado</option>
                    </select>
                    @error('status') <p class="error-text">{{ $message }}</p> @enderror
                </div>

                <div class="field field-full" id="programs-section"
                     style="{{ $isCoordinatorSelected ? '' : 'display:none;' }}">

                    <label class="field-label">Programas asignados al Coordinador</label>

                    <div class="card">
                        <div class="card-body">
                            <p class="hint">
                                Selecciona los programas que podrá visualizar y gestionar el Coordinador.
                            </p>

                            @forelse ($programs as $program)
                                <label class="checkbox-row">
                                    <input type="checkbox"
                                           name="programs[]"
                                           value="{{ $program->id }}"
                                           @checked(in_array($program->id, $selectedPrograms))>
                                    <span>{{ $program->name }}</span>
                                </label>
                            @empty
                                <p class="hint">No hay programas registrados.</p>
                            @endforelse

                            @error('programs') <p class="error-text">{{ $message }}</p> @enderror
                            @error('programs.*') <p class="error-text">{{ $message }}</p> @enderror
                        </div>
                    </div>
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

<script>
document.addEventListener('DOMContentLoaded', function () {
    const coordinatorRoleId = @json((int) $coordinatorRoleId);
    const roleCheckboxes = document.querySelectorAll('.role-checkbox');
    const programsSection = document.getElementById('programs-section');

    function updateProgramsVisibility() {
        const coordinatorSelected = Array.from(roleCheckboxes).some(function (checkbox) {
            return checkbox.checked && Number(checkbox.value) === coordinatorRoleId;
        });

        programsSection.style.display = coordinatorSelected ? '' : 'none';
    }

    roleCheckboxes.forEach(function (checkbox) {
        checkbox.addEventListener('change', updateProgramsVisibility);
    });

    updateProgramsVisibility();
});
</script>
