@extends('layouts.app')

@section('title', 'Consulta individual de asistencia')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/attendance-module.css') }}">
@endpush

@section('content')
    @php
        $history = $history ?? [
            ['session' => 16, 'date' => '26/11/2026', 'topic' => 'Procedimientos almacenados y triggers', 'status' => 'P', 'observation' => 'Asistió'],
            ['session' => 15, 'date' => '24/11/2026', 'topic' => 'Vistas indexadas y optimización', 'status' => 'FI', 'observation' => 'Falta injustificada'],
            ['session' => 14, 'date' => '19/11/2026', 'topic' => 'Subconsultas correlacionadas', 'status' => 'FJ', 'observation' => 'Justificada'],
            ['session' => 13, 'date' => '17/11/2026', 'topic' => 'Funciones de agregación', 'status' => 'T', 'observation' => 'Tardanza'],
            ['session' => 12, 'date' => '12/11/2026', 'topic' => 'Joins complejos en SQL', 'status' => 'FI', 'observation' => 'Falta injustificada'],
            ['session' => 11, 'date' => '10/11/2026', 'topic' => 'Normalización hasta 3FN', 'status' => 'P', 'observation' => 'Asistió'],
        ];
    @endphp

    <div class="attendance-ui">
        @include('teacher.attendance.interfaces.partials.heading', [
            'pageTitle' => 'Consulta individual de asistencia',
            'pageDescription' => 'Revisa el historial y los indicadores de asistencia del estudiante.',
        ])

        <div class="attendance-readonly"><span aria-hidden="true">◉</span> Vista de solo lectura. Los registros de asistencia y las fechas no se pueden editar desde esta consulta.</div>
        <form class="attendance-card attendance-filter-bar" data-filter-form>
            <label class="attendance-field"><span>Período</span>
                <select name="period"><option>2026-II</option><option>2026-I</option></select>
            </label>
            <label class="attendance-field"><span>Curso</span>
                <select name="course"><option>Taller de Base de Datos</option><option>Desarrollo de Aplicaciones Web</option></select>
            </label>
            <label class="attendance-field"><span>Sección</span>
                <select name="section"><option>IV-A</option><option>IV-B</option></select>
            </label>
            <label class="attendance-field"><span>Estudiante</span>
                <select name="student"><option>20251135 · Lozano Hancco, Johan Paul</option><option>20251118 · Huamán Condori, Rosa Angélica</option></select>
            </label>
            <button type="submit" class="attendance-button attendance-button-primary">Consultar</button>
        </form>
        <div class="attendance-alert attendance-alert-info" data-filter-alert role="status" hidden></div>

        <div class="attendance-stat-grid attendance-stat-grid-individual">
            <article class="attendance-stat">
                <span>Asistencia acumulada</span><strong>68.75%</strong>
            </article>
            <article class="attendance-stat">
                <span>Inasistencia (FI)</span><strong>31.25%</strong>
            </article>
            <article class="attendance-stat-alert attendance-stat-warning-banner">
                <strong>Alerta de inasistencia: límite excedido (≥ 30%)</strong>
                <span>Riesgo de desaprobación por inasistencia. Revisa tus faltas.</span>
            </article>
        </div>

        <section class="attendance-card">
            <div class="attendance-card-head">
                <div><h2>Historial por sesión</h2><p>Lozano Hancco, Johan Paul <span class="attendance-dot">·</span> Taller de Base de Datos</p></div>
                <span class="attendance-status attendance-status-neutral">Solo lectura</span>
            </div>
            <div class="attendance-table-wrap">
                <table class="attendance-table">
                    <thead><tr><th>Sesión</th><th>Fecha</th><th>Tema</th><th>Estado</th><th>Observación</th></tr></thead>
                    <tbody>
                        @forelse ($history as $item)
                            <tr>
                                <td>Sesión {{ $item['session'] }}</td>
                                <td>{{ $item['date'] }}</td>
                                <td>{{ $item['topic'] }}</td>
                                <td><span class="attendance-status attendance-status-{{ strtolower($item['status']) }}">{{ $item['status'] }} · {{ ['P' => 'Presente', 'T' => 'Tardanza', 'FI' => 'Falta injustificada', 'FJ' => 'Falta justificada'][$item['status']] ?? $item['status'] }}</span></td>
                                <td>{{ $item['observation'] ?: '—' }}</td>
                            </tr>
                        @empty
                            <tr><td class="attendance-empty-cell" colspan="5"><div class="attendance-empty-state"><strong>Sin registros de asistencia para el filtro</strong><span>Prueba con otro período, curso, sección o estudiante.</span></div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
