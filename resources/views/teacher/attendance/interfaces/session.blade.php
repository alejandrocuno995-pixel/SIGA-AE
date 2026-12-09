@extends('layouts.app')

@section('title', 'Sesión y pase de lista')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/attendance-module.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/attendance-module.js') }}" defer></script>
@endpush

@section('content')
    @php
        $students = $students ?? [
            ['code' => '20251042', 'name' => 'Apaza Mamani, Luis Fernando', 'status' => 'P', 'observation' => 'Asistencia puntual'],
            ['code' => '20251089', 'name' => 'Cahuana Quispe, María Elena', 'status' => 'P', 'observation' => ''],
            ['code' => '20251104', 'name' => 'Choquehuanca Díaz, Kevin Joel', 'status' => 'T', 'observation' => 'Tardanza 15 min'],
            ['code' => '20251118', 'name' => 'Huamán Condori, Rosa Angélica', 'status' => 'FI', 'observation' => 'Sin aviso previo'],
            ['code' => '20251135', 'name' => 'Lozano Hancco, Johan Paul', 'status' => 'P', 'observation' => ''],
            ['code' => '20251152', 'name' => 'Quispe Flores, Brayan Anthony', 'status' => 'FJ', 'observation' => 'Constancia N.° 0412'],
            ['code' => '20251170', 'name' => 'Vilca Ticona, Sandra Paola', 'status' => '', 'observation' => ''],
        ];
    @endphp

    <div class="attendance-ui">
        @include('teacher.attendance.interfaces.partials.heading', [
            'pageTitle' => 'Sesión y pase de lista',
            'pageDescription' => 'Registra los datos de la sesión y el estado de asistencia de cada estudiante.',
        ])

        <form class="attendance-card" data-attendance-form novalidate>
            <div class="attendance-card-head">
                <div>
                    <h2>Datos de la sesión</h2>
                    <p>Los campos marcados con <span class="required-mark">*</span> son obligatorios.</p>
                </div>
                <a class="attendance-text-link" href="{{ route('teacher.attendance.justification.form') }}">Acceso a justificación de faltas</a>
            </div>

            <div class="attendance-form-grid attendance-session-fields">
                <label class="attendance-field attendance-span-2">
                    <span>Curso (Unidad Didáctica) <span class="required-mark">*</span></span>
                    <select name="course" required>
                        <option value="">Seleccionar curso</option>
                        <option selected>Taller de Base de Datos</option>
                        <option>Desarrollo de Aplicaciones Web</option>
                    </select>
                </label>
                <label class="attendance-field">
                    <span>Fecha <span class="required-mark">*</span></span>
                    <input type="date" name="date" value="2026-11-26" required>
                </label>
                <label class="attendance-field">
                    <span>N.° de sesión <span class="required-mark">*</span></span>
                    <input type="number" name="session" min="1" value="12" required>
                </label>
                <label class="attendance-field">
                    <span>Sección / Período <span class="required-mark">*</span></span>
                    <input type="text" name="section_period" value="IV-A | 2026-II" required>
                </label>
                <label class="attendance-field attendance-session-topic">
                    <span>Tema de la sesión <span class="required-mark">*</span></span>
                    <input type="text" name="topic" value="Procedimientos almacenados, triggers y control de transacciones" required>
                </label>
                <div class="attendance-session-mark">
                    <button class="attendance-button attendance-button-primary" type="button" data-mark-all>Marcar todos presentes</button>
                </div>
            </div>

            <div class="attendance-card-head attendance-list-head">
                <div>
                    <h2>Lista de matriculados <span class="attendance-count">(28)</span></h2>
                    <p>Asigna un estado a cada persona. El tema de sesión también es obligatorio.</p>
                </div>
                <p class="attendance-legend">Estados: <b>P</b> Presente <b>T</b> Tardanza <b>FI</b> Falta injustificada <b>FJ</b> Falta justificada</p>
            </div>

            <div class="attendance-table-wrap">
                <table class="attendance-table">
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Estudiante</th>
                            <th>Estado (P / T / FI / FJ) <span class="required-mark">*</span></th>
                            <th>Observación</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($students as $index => $student)
                            <tr>
                                <td class="attendance-code">{{ $student['code'] }}</td>
                                <td>{{ $student['name'] }}</td>
                                <td>
                                    <div class="attendance-status-options" role="group" aria-label="Estado de {{ $student['name'] }}">
                                        @foreach (['P', 'T', 'FI', 'FJ'] as $status)
                                            <button
                                                class="attendance-status-option {{ $student['status'] === $status ? 'is-selected attendance-state-' . $status : '' }}"
                                                type="button"
                                                data-status-option="{{ $status }}"
                                                aria-pressed="{{ $student['status'] === $status ? 'true' : 'false' }}"
                                            >{{ $status }}</button>
                                        @endforeach
                                    </div>
                                    <input type="hidden" name="statuses[{{ $index }}]" value="{{ $student['status'] }}" data-student-status>
                                </td>
                                <td><input class="attendance-observation" type="text" name="observations[{{ $index }}]" value="{{ $student['observation'] ?? '' }}" placeholder="—" aria-label="Observación de {{ $student['name'] }}"></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="attendance-alert" data-form-alert role="alert" aria-live="polite" hidden></div>
            <div class="attendance-form-footer">
                <p class="attendance-legend">¿Necesitas justificar una inasistencia? <a class="attendance-text-link" href="{{ route('teacher.attendance.justification.form') }}">Ir a Justificación de faltas</a>.</p>
                <div class="attendance-actions">
                    <button class="attendance-button attendance-button-light" type="reset">Cancelar</button>
                    <button class="attendance-button attendance-button-primary" type="submit">Guardar</button>
                </div>
            </div>
        </form>
    </div>
@endsection
