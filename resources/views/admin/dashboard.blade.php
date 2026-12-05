@extends('layouts.app')

@section('title', 'Inicio')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Inicio</h1>
            <p class="page-lead">Bienvenido al panel de administración.</p>
        </div>
    </div>

    <div class="stats">
        <div class="stat">
            <div class="stat-value">{{ $period?->name ?? '—' }}</div>
            <div class="stat-label">Período vigente</div>
        </div>
        <div class="stat">
            <div class="stat-value">{{ $studentsCount }}</div>
            <div class="stat-label">Estudiantes matriculados</div>
        </div>
        <div class="stat">
            <div class="stat-value">{{ $coursesCount }}</div>
            <div class="stat-label">Cursos registrados</div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h2 class="card-title">Accesos principales</h2>

            <div class="grid-3">
                <div class="access">
                    <h3 class="card-title-sm">Usuarios</h3>
                    <p class="muted small">Crear cuentas y asignar roles.</p>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary btn-block mt-16">Abrir</a>
                </div>

                <div class="access">
                    <h3 class="card-title-sm">Configuración académica</h3>
                    <p class="muted small">Organizar períodos, cursos y matrículas.</p>
                    <a href="{{ route('admin.academic.index') }}" class="btn btn-secondary btn-block mt-16">Abrir</a>
                </div>

                <div class="access">
                    <h3 class="card-title-sm">Reportes</h3>
                    <p class="muted small">Consultar actas, boletas y asistencia.</p>
                    <a href="{{ route('admin.reports.index') }}" class="btn btn-secondary btn-block mt-16">Abrir</a>
                </div>
            </div>
        </div>
    </div>
@endsection
