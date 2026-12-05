@extends('layouts.guest')

@section('title', 'Actualiza tu contraseña')

@section('content')
    <h2>Actualiza tu contraseña</h2>
    <p class="auth-lead">Para continuar, establece una contraseña personal.</p>

    <form method="POST" action="{{ route('password.initial.update') }}" novalidate>
        @csrf
        @method('PUT')

        <div class="field">
            <label class="field-label" for="current_password">Contraseña actual</label>
            <input
                id="current_password"
                name="current_password"
                type="password"
                class="input @error('current_password') is-invalid @enderror"
                placeholder="••••••••"
                autocomplete="current-password"
                autofocus
            >
            @error('current_password')
                <p class="error-text">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label class="field-label" for="password">Nueva contraseña</label>
            <input
                id="password"
                name="password"
                type="password"
                class="input @error('password') is-invalid @enderror"
                placeholder="••••••••••••"
                autocomplete="new-password"
            >
            @error('password')
                <p class="error-text">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label class="field-label" for="password_confirmation">Confirmar nueva contraseña</label>
            <input
                id="password_confirmation"
                name="password_confirmation"
                type="password"
                class="input"
                placeholder="••••••••••••"
                autocomplete="new-password"
            >
        </div>

        <p class="hint">Usa al menos 8 caracteres.</p>

        <button type="submit" class="btn btn-primary btn-block mt-16">Guardar y continuar</button>
    </form>
@endsection
