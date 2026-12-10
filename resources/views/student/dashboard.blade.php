@extends('layouts.app')

@section('title', 'Mi información académica')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Mi información académica</h1>
            <p class="page-lead">
                {{ $student->full_name }} · Código {{ $student->academic_identifier }} · Período {{ $period?->name ?? '—' }}
            </p>
        </div>
    </div>

    <div class="stats">
        <div class="stat">
            <div class="stat-value">{{ $totals['average'] ?? '—' }}</div>
            <div class="stat-label">Promedio final</div>
        </div>
        <div class="stat">
            <div class="stat-value">{{ number_format($totals['fi_percent'], 2) }} %</div>
            <div class="stat-label">Faltas injustificadas</div>
        </div>
        <div class="stat">
            <div class="stat-value">{{ $totals['condition'] }}</div>
            <div class="stat-label">Condición del curso</div>
        </div>
    </div>

    @if ($rows->isEmpty())
        <div class="empty">No tienes matrículas registradas en el período vigente.</div>
    @else
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Unidad didáctica</th>
                        <th>Semestre</th>
                        <th>Sección</th>
                        <th>Turno</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rows as $row)
                        <tr>
                            <td>{{ $row['enrollment']->offering->course->name }}</td>
                            <td>{{ $row['enrollment']->offering->semester }}</td>
                            <td>{{ $row['enrollment']->offering->section }}</td>
                            <td>{{ $row['enrollment']->offering->turn }}</td>
                            <td>{{ $row['summary']['condition'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="course-actions">
            <a href="{{ route('student.attendance.index') }}" class="btn btn-secondary">Consultar asistencia</a>
            <a href="{{ route('student.grades.index') }}" class="btn btn-secondary">Consultar notas</a>
            <a href="{{ route('student.report-card') }}" class="btn btn-primary">Ver mi boleta</a>
        </div>

        <div class="notice mt-24">
            <strong>Tu información es de consulta.</strong>
            Para solicitar una corrección, comunícate con tu docente.
        </div>
    @endif
@endsection
