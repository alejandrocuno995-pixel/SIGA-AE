<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Iniciar sesión') · {{ config('institution.system.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="auth">
        <div class="auth-brand">
            <div class="brand-name">{{ config('institution.system.name') }}</div>
            <div class="brand-sub">{{ config('institution.system.subtitle') }}</div>
        </div>

        <div class="auth-card">
            @yield('content')
        </div>

        <div class="auth-foot">
            <p>{{ config('institution.name') }}</p>
            <p class="foot-name">{{ config('institution.short_name') }}</p>
            <p>{{ config('institution.program') }}</p>
        </div>
    </div>
</body>
</html>
