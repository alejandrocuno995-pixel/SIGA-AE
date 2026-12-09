@extends('layouts.app')

@section('title', 'Justificación de faltas')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/attendance-module.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/attendance-module.js') }}" defer></script>
@endpush

@section('content')
    <div class="attendance-ui">
        @include('teacher.attendance.interfaces.partials.heading', [
            'pageTitle' => 'Justificación de faltas',
            'pageDescription' => 'Registra el sustento documentario para una falta injustificada pendiente.',
        ])

        <form class="attendance-card attendance-narrow-card" data-justification-form novalidate>
            <div class="attendance-card-head">
                <div>
                    <h2>Justificación de faltas</h2>
                    <p>Registra el sustento documental para cambiar una falta injustificada (FI) a justificada (FJ).</p>
                </div>
                <span class="attendance-status attendance-status-warning">Falta pendiente · FI</span>
            </div>

            <div class="attendance-form-grid">
                <label class="attendance-field attendance-justification-wide">
                    <span>Estudiante <span class="required-mark">*</span></span>
                    <select name="student" required>
                        <option value="">Seleccionar estudiante</option>
                        <option value="20251118" selected>20251118 · Huamán Condori, Rosa Angélica</option>
                        <option value="20251152">20251152 · Quispe Flores, Brayan Anthony</option>
                    </select>
                </label>
                <label class="attendance-field attendance-justification-wide">
                    <span>Falta seleccionada <span class="required-mark">*</span></span>
                    <select name="absence" required>
                        <option value="">Seleccionar falta injustificada</option>
                        <option value="11" selected>Sesión 11 · 24/11/2026 · FI</option>
                        <option value="9">Sesión 09 · 12/11/2026 · FI</option>
                    </select>
                    <small>Solo se muestran faltas con estado FI.</small>
                </label>
                <label class="attendance-field">
                    <span>Motivo <span class="required-mark">*</span></span>
                    <select name="reason" required>
                        <option value="">Seleccionar motivo</option>
                        <option selected>Salud / Atención médica</option>
                        <option>Familiar</option>
                        <option>Laboral</option>
                        <option>Otro</option>
                    </select>
                </label>
                <label class="attendance-field">
                    <span>Número de documento <span class="required-mark">*</span></span>
                    <input type="text" name="document_number" value="CERT-MED-2026-00845" required>
                </label>
                <div class="attendance-field attendance-span-2">
                    <span>Archivo adjunto <span class="required-mark">*</span></span>
                    <div class="attendance-file-drop">
                        <div class="attendance-file-row">
                            <span class="attendance-file-name" data-file-name>Ningún archivo seleccionado</span>
                            <label class="attendance-button attendance-button-light attendance-file-button">
                                Adjuntar
                                <input type="file" name="attachment" accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png" data-justification-file required>
                            </label>
                        </div>
                        <small>Formatos permitidos: PDF, JPG o PNG (máx. 5 MB).</small>
                    </div>
                </div>
                <label class="attendance-field attendance-span-2">
                    <span>Detalle del sustento</span>
                    <textarea name="details" rows="4" placeholder="Describe brevemente el sustento presentado"></textarea>
                </label>
            </div>

            <div class="attendance-info-note">
                <span class="attendance-note-icon" aria-hidden="true">i</span>
                <p>Al guardar, la falta cambia de <b>FI</b> a <b>FJ</b> y se actualiza el porcentaje de asistencia.</p>
            </div>
            <div class="attendance-alert" data-form-alert role="alert" aria-live="polite" hidden></div>
            <div class="attendance-form-footer">
                <a class="attendance-button attendance-button-light" href="{{ route('teacher.attendance.index') }}">Cancelar</a>
                <button class="attendance-button attendance-button-primary" type="submit">Guardar justificación</button>
            </div>
        </form>
    </div>
@endsection
