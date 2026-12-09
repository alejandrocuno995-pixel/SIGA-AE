@extends('layouts.app')

@section('title', 'Mi asistencia')

@section('content')
    @include('student.record-selection')
    <div class="page-head">
        <div>
            <h1 class="page-title">Mi asistencia</h1>
            <p class="page-lead">
                {{ $enrollment->offering->course->name }} · {{ $enrollment->offering->period->name }} ·
                {{ count($sessions) }} sesiones de clase
            </p>
        </div>
    </div>

    <div class="stats">
        <div class="stat">
            <div class="stat-value">{{ $summary['fi_percent'] }} %</div>
            <div class="stat-label">Faltas injustificadas</div>
        </div>
        <div class="stat">
            <div class="stat-value">{{ $summary['p'] + $summary['t'] }}</div>
            <div class="stat-label">Asistencias registradas</div>
        </div>
        <div class="stat">
            <div class="stat-value">{{ $summary['fi'] + $summary['fj'] }}</div>
            <div class="stat-label">Inasistencias</div>
        </div>
    </div>

    <div class="notice mb-20">
        <strong>Asistencia del curso</strong>
        {{ $summary['total'] }} sesiones · P: {{ $summary['p'] }} · T: {{ $summary['t'] }} ·
        FI: {{ $summary['fi'] }} · FJ: {{ $summary['fj'] }}.
        Se considera DPI al superar el {{ number_format($maxUnjustifiedPercent, 0) }} % de faltas injustificadas.
    </div>

    <div class="table-wrap">
        <table class="table table-compact">
            <thead>
                <tr>
                    <th class="num">Sesión</th>
                    <th>Fecha</th>
                    <th>Tema</th>
                    <th>Estado</th>
                    <th>Sustento</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($sessions as $item)
                    <tr>
                        <td class="num">{{ $item['session']->number }}</td>
                        <td>{{ $item['session']->date->format('d/m/Y') }}</td>
                        <td>{{ $item['session']->topic ?? '—' }}</td>
                        <td>
                            @if ($item['status'])
                                {{ $labels[$item['status']] ?? $item['status'] }}
                            @else
                                <span class="muted">Sin registro</span>
                            @endif
                        </td>
                        <td class="muted">{{ $item['justification'] ?? '—' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
