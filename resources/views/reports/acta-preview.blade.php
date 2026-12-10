@extends('layouts.app')

@section('title', 'Acta de evaluación')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Acta de evaluación</h1>
            <p class="page-lead">Revisa el consolidado del curso antes de descargar el documento.</p>
        </div>
    </div>

    <div class="doc-toolbar">
        <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('home') }}"
           class="btn btn-secondary">Volver</a>

        <a href="{{ route('reports.acta.pdf', $offering) }}" class="btn btn-primary">Ver documento PDF</a>
    </div>

    <div class="card">
        <div class="card-body">
            <h2 class="card-title">{{ $offering->document_label }}</h2>
            <p class="muted small">
                Docente: {{ $offering->teacher->full_name }} ·
                Programa: {{ $offering->course->program->name }}
            </p>
        </div>
    </div>

    <div class="table-wrap mt-16">
        <table class="table">
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Estudiante</th>
                    <th class="num">Promedio</th>
                    <th class="num">Nota final</th>
                    <th>Condición</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($rows as $row)
                    <tr>
                        <td>{{ $row['student']->academic_identifier }}</td>
                        <td>{{ $row['student']->full_name }}</td>
                        <td class="num mono-num">{{ $row['average'] === null ? '—' : number_format($row['average'], 2) }}</td>
                        <td class="num mono-num">{{ $row['final'] ?? '—' }}</td>
                        <td>{{ $row['condition'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <p class="table-caption">
        {{ $counts['total'] }} {{ $counts['total'] === 1 ? 'estudiante' : 'estudiantes' }} |
        {{ $counts[\App\Services\AcademicService::APROBADO] }} aprobados |
        {{ $counts[\App\Services\AcademicService::DESAPROBADO] }} {{ $counts[\App\Services\AcademicService::DESAPROBADO] === 1 ? 'desaprobado' : 'desaprobados' }} |
        {{ $counts[\App\Services\AcademicService::DPI] }} DPI
    </p>
@endsection
