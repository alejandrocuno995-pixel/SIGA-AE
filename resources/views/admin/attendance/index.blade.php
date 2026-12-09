@extends('layouts.app')

@section('title', 'Asistencia')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Asistencia</h1>
            <p class="page-lead">Consolidado de asistencia de los cursos del período {{ $period?->name }}.</p>
        </div>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Unidad didáctica</th>
                    <th>Docente</th>
                    <th>Sección</th>
                    <th>Turno</th>
                    <th class="num">Sesiones</th>
                    <th class="num">Matriculados</th>
                    <th class="actions">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($offerings as $offering)
                    <tr>
                        <td>{{ $offering->course->name }}</td>
                        <td>{{ $offering->teacher->full_name }}</td>
                        <td>{{ $offering->section }}</td>
                        <td>{{ $offering->turn }}</td>
                        <td class="num">{{ $offering->attendance_sessions_count }}</td>
                        <td class="num">{{ $offering->enrolled_count }}</td>
                        <td class="actions">
                            <a href="{{ route('reports.attendance', $offering) }}" class="table-link">Ver reporte</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center muted">No hay cursos registrados en el período vigente.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card mt-18"><div class="card-body">
        <h2 class="card-title">Justificar faltas</h2>
        @forelse ($pending as $record)
            <details class="mt-16"><summary>{{ $record->enrollment->student->full_name }} · {{ $record->session->offering->course->name }} · Sesión {{ $record->session->number }} ({{ $record->session->date->format('d/m/Y') }})</summary>
                @include('partials.justify-absence', ['justifyRoute' => 'admin.attendance.justify'])
            </details>
        @empty <p class="muted">No hay faltas injustificadas pendientes.</p> @endforelse
    </div></div>
@endsection
