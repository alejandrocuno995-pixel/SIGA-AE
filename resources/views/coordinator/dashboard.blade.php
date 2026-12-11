@extends('layouts.app')

@section('title', 'Inicio')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Inicio</h1>
            <p class="page-lead">Bienvenido al panel de coordinación académica.</p>
        </div>
    </div>

    {{-- Indicadores del coordinador: únicamente información de sus programas asignados. --}}
    <div class="stats">
        <div class="stat">
            <div class="stat-value">{{ $period?->name ?? '—' }}</div>
            <div class="stat-label">Período vigente</div>
        </div>

        <div class="stat">
            <div class="stat-value">{{ $studentsCount }}</div>
            <div class="stat-label">Estudiantes matriculados en mis programas</div>
        </div>

        <div class="stat">
            <div class="stat-value">{{ $offerings->count() }}</div>
            <div class="stat-label">Asignaciones académicas de mis programas</div>
        </div>
    </div>

    {{-- Accesos principales con la misma estructura del panel Administrador,
         pero limitados a las funciones del Coordinador. --}}
    <div class="card">
        <div class="card-body">
            <h2 class="card-title">Accesos principales</h2>

            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px;">
                <div style="display:flex;flex-direction:column;gap:10px;min-width:0;">
                    <h3>Unidades didácticas</h3>
                    <p class="muted">Consultar, registrar y modificar las unidades didácticas de los programas asignados.</p>
                    <a href="{{ url('/coordinador/unidades-didacticas') }}" class="btn btn-secondary" style="display:block;width:100%;text-align:center;">Abrir</a>
                </div>

                <div style="display:flex;flex-direction:column;gap:10px;min-width:0;">
                    <h3>Gestión de itinerarios</h3>
                    <p class="muted">Organizar las unidades didácticas por semestre y orden en los programas asignados.</p>
                    <a href="{{ url('/coordinador/itinerarios') }}" class="btn btn-secondary" style="display:block;width:100%;text-align:center;">Abrir</a>
                </div>

                <div style="display:flex;flex-direction:column;gap:10px;min-width:0;">
                    <h3>Asignaciones de carga docente</h3>
                    <p class="muted">Revisar las unidades, docentes, semestres, secciones y turnos asignados.</p>
                    <a href="#asignaciones-docentes" class="btn btn-secondary" style="display:block;width:100%;text-align:center;">Ver asignaciones</a>
                </div>
            </div>
        </div>
    </div>

    {{-- Programas que pertenecen al coordinador. --}}
    <div class="card mt-24">
        <div class="card-body">
            <h2 class="card-title">Mis programas académicos</h2>

            @forelse ($programs as $program)
                <span class="badge">{{ $program->name }}</span>
            @empty
                <p class="muted">No tienes programas académicos asignados.</p>
            @endforelse

            <h2 class="card-title mt-24" id="asignaciones-docentes">Asignaciones de carga docente</h2>

            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Programa</th>
                            <th>Unidad didáctica</th>
                            <th>Docente</th>
                            <th>Semestre</th>
                            <th>Sección</th>
                            <th>Turno</th>
                            <th>Matriculados</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($offerings as $offering)
                            <tr>
                                <td>{{ $offering->course->program->name }}</td>
                                <td>{{ $offering->course->name }}</td>
                                <td>{{ $offering->teacher?->full_name ?? 'Sin asignar' }}</td>
                                <td>{{ $offering->semester }}</td>
                                <td>{{ $offering->section }}</td>
                                <td>{{ $offering->turn }}</td>
                                <td>{{ $offering->enrolled_count }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="muted">No hay asignaciones registradas para los programas asignados.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
