@extends('layouts.app')

@section('title', 'Reporte de asistencia')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Reporte de asistencia</h1>
            <p class="page-lead">Consolidado de los estudiantes de la carga lectiva.</p>
        </div>
    </div>

    <form method="GET" action="{{ route('reports.attendance') }}" class="filters-inline mb-20">
        <div class="field">
            <label class="field-label" for="curso">Unidad didáctica</label>
            <select id="curso" name="curso" class="select">
                @foreach ($options as $item)
                    <option value="{{ $item->id }}" @selected($item->id === $offering->id)>{{ $item->course->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="field">
            <label class="field-label" for="periodo">Período</label>
            <select id="periodo" class="select" disabled>
                <option>{{ $offering->period->name }}</option>
            </select>
        </div>

        <div class="field">
            <label class="field-label" for="seccion">Sección</label>
            <select id="seccion" class="select" disabled>
                <option>{{ $offering->section }}</option>
            </select>
        </div>

        <button type="submit" class="btn btn-secondary">Consultar</button>
    </form>

    <div class="card-head-row">
        <p class="small">
            <strong>{{ $sessionCount }}</strong> sesiones registradas ·
            Docente: {{ $offering->teacher->full_name }}
        </p>

        <div class="page-actions">
            <a href="{{ route('reports.attendance.export', [$offering, 'excel']) }}" class="btn btn-secondary">
                Descargar Excel
            </a>
            <a href="{{ route('reports.attendance.export', [$offering, 'csv']) }}" class="btn btn-secondary">
                Descargar CSV
            </a>
        </div>
    </div>

    <div class="table-wrap mt-16">
        <table class="table">
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Estudiante</th>
                    <th class="num">P</th>
                    <th class="num">T</th>
                    <th class="num">FI</th>
                    <th class="num">FJ</th>
                    <th class="num">% de FI</th>
                    <th>Situación</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rows as $row)
                    <tr>
                        <td>{{ $row['student']->academic_identifier }}</td>
                        <td>{{ $row['student']->full_name }}</td>
                        <td class="num">{{ $row['attendance']['p'] }}</td>
                        <td class="num">{{ $row['attendance']['t'] }}</td>
                        <td class="num">{{ $row['attendance']['fi'] }}</td>
                        <td class="num">{{ $row['attendance']['fj'] }}</td>
                        <td class="num">{{ number_format($row['attendance']['fi_percent'], 2) }} %</td>
                        <td>{{ $row['attendance']['situation'] }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center muted">El curso no tiene estudiantes matriculados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <p class="table-caption">
        P: presente · T: tardanza · FI: falta injustificada · FJ: falta justificada ·
        Situación DPI cuando las faltas injustificadas superan el {{ number_format($maxUnjustifiedPercent, 0) }} %.
    </p>
@endsection
