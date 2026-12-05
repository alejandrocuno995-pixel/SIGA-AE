@extends('layouts.app')

@section('title', 'Mi perfil')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Mi perfil</h1>
            <p class="page-lead">Actualiza tus datos de contacto y la contraseña de acceso.</p>
        </div>
    </div>

    <div class="grid-2">
        <div class="card">
            <div class="card-body">
                <h2 class="card-title">Datos de la cuenta</h2>

                <form method="POST" action="{{ route('profile.update') }}" novalidate>
                    @csrf
                    @method('PUT')

                    <div class="field">
                        <label class="field-label" for="full_name">Nombre completo</label>
                        <input id="full_name" type="text" class="input" value="{{ $user->full_name }}" disabled>
                    </div>

                    <div class="field">
                        <label class="field-label" for="username">Usuario</label>
                        <input id="username" type="text" class="input" value="{{ $user->username }}" disabled>
                    </div>

                    <div class="field">
                        <label class="field-label" for="email">Correo electrónico</label>
                        <input id="email" name="email" type="email" class="input"
                               value="{{ old('email', $user->email) }}"
                               placeholder="correo@example.com">
                        @error('email') <p class="error-text">{{ $message }}</p> @enderror
                    </div>

                    <div class="field">
                        <label class="field-label" for="role">Rol</label>
                        <input id="role" type="text" class="input" value="{{ $user->role_name }}" disabled>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Guardar cambios</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h2 class="card-title">Cambiar contraseña</h2>

                <form method="POST" action="{{ route('profile.password') }}" novalidate>
                    @csrf
                    @method('PUT')

                    <div class="field">
                        <label class="field-label" for="current_password">Contraseña actual</label>
                        <input id="current_password" name="current_password" type="password" class="input"
                               placeholder="••••••••" autocomplete="current-password">
                        @error('current_password') <p class="error-text">{{ $message }}</p> @enderror
                    </div>

                    <div class="field">
                        <label class="field-label" for="password">Nueva contraseña</label>
                        <input id="password" name="password" type="password" class="input"
                               placeholder="••••••••" autocomplete="new-password">
                        @error('password') <p class="error-text">{{ $message }}</p> @enderror
                    </div>

                    <div class="field">
                        <label class="field-label" for="password_confirmation">Confirmar nueva contraseña</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" class="input"
                               placeholder="••••••••" autocomplete="new-password">
                    </div>

                    <p class="hint mt-8">La nueva contraseña debe tener al menos 8 caracteres.</p>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Actualizar contraseña</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
