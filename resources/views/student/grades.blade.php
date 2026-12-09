@extends('layouts.app')

@section('title', 'Mis notas')

@section('content')
    @include('student.record-selection')
    <div class="page-head">
        <div>
            <h1 class="page-title">Mis notas</h1>
            <p class="page-lead">
                {{ $enrollment->offering->course->name }} · {{ $enrollment->offering->period->name }} ·
                Docente: {{ $enrollment->offering->teacher->full_name }}
            </p>
        </div>
    </div>

    <div class="stats">
        <div class="stat">
            <div class="stat-value">{{ $summary['average'] === null ? '—' : number_format($summary['average'], 2) }}</div>
            <div class="stat-label">Promedio ponderado</div>
        </div>
        <div class="stat">
            <div class="stat-value">{{ $summary['final'] ?? '—' }}</div>
            <div class="stat-label">Nota final</div>
        </div>
        <div class="stat">
            <div class="stat-value">{{ $summary['condition'] }}</div>
            <div class="stat-label">Condición</div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h2 class="card-title">Evaluaciones del curso</h2>

            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Evaluación</th>
                            <th class="num">Peso</th>
                            <th class="num">Nota</th>
                            <th class="num">Aporte</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($evaluations as $evaluation)
                            @php $score = $scores->get($evaluation->id)?->score; @endphp
                            <tr>
                                <td>{{ $evaluation->name }}</td>
                                <td class="num">{{ $evaluation->weight }} %</td>
                                <td class="num mono-num">{{ $score === null ? '—' : number_format($score, 2) }}</td>
                                <td class="num mono-num">
                                    {{ $evaluation->type === 'RECUPERACION' ? 'Recuperación' : ($score === null ? '—' : number_format($score * $evaluation->weight / 100, 2)) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <p class="table-caption">
                Nota final = promedio ponderado redondeado · Escala 0 a {{ config('institution.grading.max') }} ·
                Se aprueba con nota final mayor o igual a {{ $passingGrade }}.
                La recuperación mejora la nota final cuando supera el resultado ordinario; no agrega peso al 100 %.
            </p>
        </div>
    </div>

    <div class="notice mt-20">
        <strong>Asistencia del curso</strong>
        {{ $summary['attendance']['total'] }} sesiones · P: {{ $summary['attendance']['p'] }} ·
        T: {{ $summary['attendance']['t'] }} · FI: {{ $summary['attendance']['fi'] }} ·
        FJ: {{ $summary['attendance']['fj'] }} · Faltas injustificadas:
        {{ number_format($summary['attendance']['fi_percent'], 2) }} %.
        Al superar el {{ number_format($maxUnjustifiedPercent, 0) }} % la condición cambia a DPI.
    </div>
@endsection
