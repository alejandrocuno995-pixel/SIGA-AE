@extends('layouts.app')

@section('title', 'Consulta consolidada de asistencia')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/attendance-module.css') }}">
@endpush

@section('content')
    @php
        $summaryRows = $summaryRows ?? [
            ['code' => '20251042', 'name' => 'Apaza Mamani, Luis Fernando', 'p' => 15, 't' => 1, 'fi' => 0, 'fj' => 0, 'attendance' => 100, 'absence' => 0, 'condition' => 'Regular'],
            ['code' => '20251089', 'name' => 'Cahuana Quispe, María Elena', 'p' => 14, 't' => 0, 'fi' => 1, 'fj' => 1, 'attendance' => 93.75, 'absence' => 6.25, 'condition' => 'Regular'],
            ['code' => '20251104', 'name' => 'Choquehuanca Díaz, Kevin Joel', 'p' => 11, 't' => 2, 'fi' => 3, 'fj' => 0, 'attendance' => 81.25, 'absence' => 18.75, 'condition' => 'Observado'],
            ['code' => '20251118', 'name' => 'Huamán Condori, Rosa Angélica', 'p' => 12, 't' => 1, 'fi' => 1, 'fj' => 2, 'attendance' => 87.5, 'absence' => 12.5, 'condition' => 'Regular'],
            ['code' => '20251135', 'name' => 'Lozano Hancco, Johan Paul', 'p' => 10, 't' => 1, 'fi' => 4, 'fj' => 1, 'attendance' => 68.75, 'absence' => 31.25, 'condition' => 'Alerta DPI'],
            ['code' => '20251152', 'name' => 'Quispe Flores, Brayan Anthony', 'p' => 13, 't' => 0, 'fi' => 2, 'fj' => 1, 'attendance' => 87.5, 'absence' => 12.5, 'condition' => 'Regular'],
            ['code' => '20251170', 'name' => 'Vilca Ticona, Sandra Paola', 'p' => 16, 't' => 0, 'fi' => 0, 'fj' => 0, 'attendance' => 100, 'absence' => 0, 'condition' => 'Regular'],
        ];
        $sessionCount = $sessionCount ?? 16;
    @endphp

    <div class="attendance-ui">
        @include('teacher.attendance.interfaces.partials.heading', [
            'pageTitle' => 'Consulta consolidada de asistencia',
            'pageDescription' => 'Consulta los totales y condiciones de asistencia del curso.',
        ])

        <form class="attendance-card attendance-filter-bar attendance-filter-bar-consolidated" data-filter-form>
            <label class="attendance-field"><span>Período <span class="required-mark">*</span></span>
                <select name="period" required><option value="">Seleccionar período</option><option selected>2026-II</option><option>2026-I</option></select>
            </label>
            <label class="attendance-field"><span>Curso <span class="required-mark">*</span></span>
                <select name="course" required><option value="">Seleccionar curso</option><option selected>Taller de Base de Datos</option><option>Desarrollo de Aplicaciones Web</option></select>
            </label>
            <label class="attendance-field"><span>Sección</span>
                <select name="section"><option>Todos</option><option>IV-A</option></select>
            </label>
            <label class="attendance-field"><span>Estudiante</span>
                <select name="student"><option>Todos</option><option>20251135 · Lozano Hancco, Johan Paul</option><option>20251118 · Huamán Condori, Rosa Angélica</option></select>
            </label>
            <button type="submit" class="attendance-button attendance-button-primary">Consultar</button>
        </form>
        <div class="attendance-alert attendance-alert-info" data-filter-alert role="status" hidden></div>

        @if ($sessionCount > 0)
            <section class="attendance-card">
                <div class="attendance-card-head">
                    <div><h2>Consolidado por estudiante</h2><p>Taller de Base de Datos <span class="attendance-dot">·</span> IV-A <span class="attendance-dot">·</span> {{ $sessionCount }} sesiones</p></div>
                    <span class="attendance-status attendance-status-neutral">2026-II</span>
                </div>
                <div class="attendance-table-wrap">
                    <table class="attendance-table attendance-summary-table">
                        <thead>
                            <tr><th>Cód.</th><th>Estudiante</th><th class="attendance-number">P</th><th class="attendance-number">T</th><th class="attendance-number">FI</th><th class="attendance-number">FJ</th><th class="attendance-number">% Asist.</th><th class="attendance-number">% Inasist.</th><th>Estado / condición</th></tr>
                        </thead>
                        <tbody>
                            @foreach ($summaryRows as $row)
                                <tr>
                                    <td class="attendance-code">{{ $row['code'] }}</td><td>{{ $row['name'] }}</td>
                                    <td class="attendance-number">{{ $row['p'] }}</td><td class="attendance-number">{{ $row['t'] }}</td><td class="attendance-number">{{ $row['fi'] }}</td><td class="attendance-number">{{ $row['fj'] }}</td>
                                    <td class="attendance-number">{{ number_format($row['attendance'], 2) }}%</td><td class="attendance-number">{{ number_format($row['absence'], 2) }}%</td>
                                    <td><span class="attendance-status attendance-condition-{{ \Illuminate\Support\Str::slug($row['condition']) }}">{{ $row['condition'] }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="2">Totales / Promedio del curso (28 estudiantes)</th>
                                <th class="attendance-number">392</th>
                                <th class="attendance-number">18</th>
                                <th class="attendance-number">28</th>
                                <th class="attendance-number">10</th>
                                <th class="attendance-number">86.4%</th>
                                <th class="attendance-number">13.6%</th>
                                <th>4 DPI</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </section>
        @else
            <div class="attendance-empty-state attendance-card"><strong>Sin sesiones para consultar</strong><span>Registra sesiones de asistencia para el período y curso seleccionados.</span></div>
        @endif

        <aside class="attendance-export-note">
            <strong>Referencia de columnas para exportación Excel/CSV</strong>
            <p>Código, Apellidos y nombres, Período, Curso, Sección, P, T, FI, FJ, % Asistencia, % Inasistencia y Estado.</p>
        </aside>
        <p class="attendance-demo-note">Período y Curso son obligatorios para consultar el consolidado.</p>
    </div>
@endsection
