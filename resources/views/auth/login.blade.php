@extends('layouts.guest')

@section('title', 'Iniciar sesión')

@section('content')
    <h2>Iniciar sesión</h2>
    <p class="auth-lead">Ingresa con tu cuenta institucional.</p>

    @if ($errors->any())
        @php
            $lines = explode("\n", $errors->first());
        @endphp
        <div class="auth-alert" role="alert">
            <p class="auth-alert-title">{{ $lines[0] }}</p>
            @if (isset($lines[1]))
                <p class="auth-alert-text">{{ $lines[1] }}</p>
            @endif
        </div>
    @endif

    <form method="POST" action="{{ route('login.store') }}" novalidate>
        @csrf

        <div class="field">
            <label class="field-label" for="login">Usuario o correo</label>
            <input
                id="login"
                name="login"
                type="text"
                class="input"
                value="{{ old('login') }}"
                placeholder="usuario@ejemplo.com"
                autocomplete="username"
                autofocus
            >
        </div>

        <div class="field">
            <label class="field-label" for="password">Contraseña</label>
            <input
                id="password"
                name="password"
                type="password"
                class="input"
                placeholder="••••••••"
                autocomplete="current-password"
            >
        </div>

        <button type="submit" class="btn btn-primary btn-block mt-8">Iniciar sesión</button>
    </form>

    <p class="auth-note">¿No puedes ingresar? Contacta al administrador.</p>

    <div class="auth-demo">
        <strong>Cuentas de demostración</strong><br>
        admin / admin123 &nbsp;·&nbsp; ctorres / docente123 &nbsp;·&nbsp; 2026002 / estudiante123
    </div>
@endsection
