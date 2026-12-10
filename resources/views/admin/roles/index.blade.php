@extends('layouts.app')
@section('title', 'Roles y permisos')
@section('content')
<div class="page-head"><div><h1 class="page-title">Roles y permisos</h1>
    <p class="page-lead">Funciones de los tres perfiles del sistema académico.</p></div></div>
<div class="roles-layout">
    <div class="card"><div class="card-body"><h2 class="card-title">Perfiles</h2>
        <div class="role-list">@foreach ($roles as $role)
            <a class="role-item {{ $selected?->id === $role->id ? 'is-active' : '' }}" href="{{ route('admin.roles.index', ['rol' => $role->id]) }}">{{ $role->name }}</a>
        @endforeach</div>
    </div></div>
    <div class="card"><div class="card-body"><h2 class="card-title">Funciones del perfil {{ $selected?->name }}</h2>
        @if ($selected?->name === 'Administrador')
            <p>Acceso total al sistema. Este perfil conserva sus funciones de administración.</p>
        @elseif ($selected?->name === 'Docente')
            <p>Acceso a sus cursos asignados. La administración de cuentas corresponde al administrador.</p>
        @else
            <p>Acceso de consulta a su información académica personal.</p>
        @endif
        <ul>@foreach ($capabilities as $capability)<li class="mt-16">{{ $capability }}</li>@endforeach</ul>
        <p class="hint mt-20">El perfil se asigna en Usuarios. Sus funciones están definidas para proteger la asistencia y las evaluaciones.</p>
    </div></div>
</div>
@endsection
