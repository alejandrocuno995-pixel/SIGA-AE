
@extends('layouts.app')

@section('title', 'Unidades didácticas')

@section('content')

<style>
    .coordinator-courses .page-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        margin-bottom: 22px;
    }

    .coordinator-courses .page-title {
        margin: 0;
    }

    .coordinator-courses .page-lead {
        margin-top: 6px;
        color: #6b7280;
    }

    .coordinator-courses .card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .04);
    }

    .coordinator-courses .card-body {
        padding: 22px;
    }

    .coordinator-courses .card-title {
        margin: 0 0 18px;
        font-size: 18px;
        font-weight: 700;
        color: #111827;
    }

    .coordinator-courses .card-title-sm {
        margin: 0 0 16px;
        font-size: 15px;
        font-weight: 700;
    }

    .coordinator-courses .table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .coordinator-courses .table {
        width: 100%;
        border-collapse: collapse;
    }

    .coordinator-courses .table th,
    .coordinator-courses .table td {
        padding: 12px 10px;
        border-bottom: 1px solid #e5e7eb;
        text-align: left;
        white-space: nowrap;
    }

    .coordinator-courses .table th {
        background: #f8fafc;
        color: #475569;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: .03em;
    }

    .coordinator-courses .table td {
        color: #374151;
        font-size: 13px;
    }

    .coordinator-courses .table tbody tr:hover {
        background: #f9fafb;
    }

    .coordinator-courses .num {
        text-align: center !important;
    }

    .coordinator-courses .actions {
        text-align: right !important;
    }

    .coordinator-courses .field {
        margin-bottom: 15px;
    }

    .coordinator-courses .field-label {
        display: block;
        margin-bottom: 7px;
        color: #374151;
        font-size: 13px;
        font-weight: 600;
    }

    .coordinator-courses .input,
    .coordinator-courses .select {
        width: 100%;
        min-height: 44px;
        box-sizing: border-box;
        padding: 10px 13px;
        border: 1px solid #d1d5db;
        border-radius: 9px;
        background: #fff;
        color: #1f2937;
        font-size: 14px;
    }

    .coordinator-courses .input:focus,
    .coordinator-courses .select:focus {
        outline: none;
        border-color: #64748b;
        box-shadow: 0 0 0 3px rgba(100, 116, 139, .13);
    }

    .coordinator-courses .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }

    .coordinator-courses .btn {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        min-height: 40px;
        padding: 9px 16px;
        border: 0;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
    }

    .coordinator-courses .btn-primary {
        background: #111827;
        color: #fff;
    }

    .coordinator-courses .btn-primary:hover {
        background: #374151;
    }

    .coordinator-courses .btn-secondary {
        background: #f3f4f6;
        color: #374151;
    }

    .coordinator-courses .btn-secondary:hover {
        background: #e5e7eb;
    }

    .coordinator-courses .btn-link {
        padding: 5px 8px;
        border: 0;
        background: transparent;
        color: #2563eb;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
    }

    .coordinator-courses .btn-block {
        width: 100%;
    }

    .coordinator-courses .muted {
        color: #6b7280 !important;
    }

    .coordinator-courses .badge {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        background: #eff6ff;
        color: #1d4ed8;
        font-size: 11px;
        font-weight: 700;
    }

    .coordinator-courses .section-alert {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin: 14px 0 18px;
        padding: 13px 15px;
        border: 1px solid;
        border-radius: 10px;
        font-size: 13px;
        line-height: 1.5;
    }

    .coordinator-courses .section-alert strong {
        display: block;
        margin-bottom: 3px;
    }

    .coordinator-courses .section-alert-success {
        color: #166534;
        background: #f0fdf4;
        border-color: #bbf7d0;
    }

    .coordinator-courses .section-alert-error {
        color: #991b1b;
        background: #fef2f2;
        border-color: #fecaca;
    }

    .coordinator-courses .error-text {
        display: block;
        margin-top: 5px;
        color: #dc2626;
        font-size: 12px;
    }

    .coordinator-courses .pop {
        position: relative;
    }

    .coordinator-courses .pop > summary {
        list-style: none;
        cursor: pointer;
    }

    .coordinator-courses .pop > summary::-webkit-details-marker {
        display: none;
    }

    .coordinator-courses .pop-panel {
        position: absolute;
        top: 35px;
        right: 0;
        z-index: 50;
        width: min(390px, calc(100vw - 40px));
        padding: 20px;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 15px 40px rgba(15, 23, 42, .16);
    }

    .coordinator-courses .edit-modal[open] > .pop-panel {
        position: fixed;
        top: 50%;
        left: 50%;
        right: auto;
        transform: translate(-50%, -50%);
        width: min(560px, calc(100vw - 32px));
        max-height: calc(100vh - 40px);
        overflow-y: auto;
        box-sizing: border-box;
        padding: 30px;
        border-radius: 16px;
        box-shadow:
            0 0 0 100vmax rgba(15, 23, 42, .48),
            0 20px 60px rgba(15, 23, 42, .20);
        cursor: grab;
        touch-action: pan-y;
    }

    .coordinator-courses .edit-modal[open] > .pop-panel.is-dragging {
        cursor: grabbing;
        user-select: none;
        -webkit-user-select: none;
        touch-action: none;
    }

    /* Flecha desplegable visible en los campos select */
    .coordinator-courses select.select {
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        padding-right: 42px;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%234b5563' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 14px center;
        background-size: 16px 16px;
        cursor: pointer;
    }

    .coordinator-courses .edit-modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
    }

    .coordinator-courses .edit-modal-title {
        margin: 0;
        color: #111827;
        font-size: 22px;
        font-weight: 700;
    }

    .coordinator-courses .edit-modal-description {
        margin: 10px 0 22px;
        color: #6b7280;
        font-size: 13px;
    }

    .coordinator-courses .edit-modal-close {
        width: 36px;
        height: 36px;
        border: 0;
        border-radius: 50%;
        background: #f3f4f6;
        color: #374151;
        font-size: 25px;
        cursor: pointer;
    }

    .coordinator-courses .edit-modal-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 22px;
    }

    .coordinator-courses .empty-state {
        padding: 28px 15px !important;
        color: #6b7280 !important;
        text-align: center !important;
    }

    .coordinator-courses .program-list {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 18px;
    }

    @media (max-width: 700px) {
        .coordinator-courses .card-body {
            padding: 16px;
        }

        .coordinator-courses .form-grid {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .coordinator-courses .page-head {
            align-items: flex-start;
            flex-direction: column;
        }

        .coordinator-courses .edit-modal[open] > .pop-panel {
            padding: 22px 18px;
        }
    }
</style>

<div class="coordinator-courses">

    <div class="page-head">
        <div>
            <h1 class="page-title">Unidades didácticas</h1>
            <p class="page-lead">
                Consulta, registra y modifica las unidades didácticas
                de tus programas asignados.
            </p>
        </div>
    </div>

    {{-- Mensaje de operación exitosa --}}
    @if (session('status'))
        <div class="section-alert section-alert-success" role="status">
            <div>
                <strong>Operación realizada</strong>
                {{ session('status') }}
            </div>
        </div>
    @endif

    {{-- Errores de validación --}}
    @if ($errors->any())
        <div class="section-alert section-alert-error" role="alert">
            <div>
                <strong>No se pudo completar la operación</strong>
                <ul style="margin:5px 0 0 18px;padding:0;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- Programas asignados --}}
    <div class="card" style="margin-bottom:20px;">
        <div class="card-body">
            <h2 class="card-title">Mis programas asignados</h2>

            <div class="program-list">
                @forelse ($programs as $program)
                    <span class="badge">
                        {{ $program->code }} — {{ $program->name }}
                    </span>
                @empty
                    <p class="muted">
                        No tienes programas de estudios asignados.
                    </p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Listado de unidades didácticas --}}
    <div class="card" style="margin-bottom:20px;">
        <div class="card-body">

            <div style="display:flex;align-items:center;justify-content:space-between;gap:15px;margin-bottom:18px;flex-wrap:wrap;">
                <h2 class="card-title" style="margin:0;">
                    Listado de unidades didácticas
                </h2>

                <span class="badge">
                    Total: {{ $courses->count() }}
                </span>
            </div>

            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Unidad didáctica</th>
                            <th>Programa</th>
                            <th class="num">Horas</th>
                            <th class="num">Créditos</th>
                            <th class="actions">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($courses as $course)
                            <tr>
                                <td>{{ $course->code }}</td>

                                <td>
                                    <strong>{{ $course->name }}</strong>
                                </td>

                                <td>
                                    {{ $course->program->code ?? '—' }}
                                </td>

                                <td class="num">
                                    {{ $course->total_hours }}
                                </td>

                                <td class="num">
                                    {{ $course->credits }}
                                </td>

                                <td class="actions">
                                    <details class="pop edit-modal">

                                        <summary class="btn-link">
                                            Editar
                                        </summary>

                                        <div class="pop-panel">

                                            <div class="edit-modal-header">
                                                <h3 class="edit-modal-title">
                                                    Editar unidad didáctica
                                                </h3>

                                                <button
                                                    type="button"
                                                    class="edit-modal-close"
                                                    aria-label="Cerrar ventana"
                                                    onclick="this.closest('details').open = false;">
                                                    &times;
                                                </button>
                                            </div>

                                            <p class="edit-modal-description">
                                                Modifica los datos de la unidad
                                                didáctica y guarda los cambios.
                                            </p>

                                            <form
                                                method="POST"
                                                action="{{ route('coordinator.courses.update', $course) }}">

                                                @csrf
                                                @method('PUT')

                                                <div class="field">
                                                    <label
                                                        class="field-label"
                                                        for="edit_program_{{ $course->id }}">
                                                        Programa de estudios
                                                    </label>

                                                    <select
                                                        class="select"
                                                        id="edit_program_{{ $course->id }}"
                                                        name="program_id"
                                                        required>

                                                        @foreach ($programs as $program)
                                                            <option
                                                                value="{{ $program->id }}"
                                                                @selected($course->program_id == $program->id)>
                                                                {{ $program->name }}
                                                            </option>
                                                        @endforeach

                                                    </select>
                                                </div>

                                                <div class="field">
                                                    <label
                                                        class="field-label"
                                                        for="edit_name_select_{{ $course->id }}">
                                                        Nombre de la unidad didáctica
                                                    </label>

                                                    <select
                                                        class="select edit-name-select"
                                                        id="edit_name_select_{{ $course->id }}"
                                                        name="name"
                                                        data-custom-input="edit_name_custom_{{ $course->id }}"
                                                        required>
                                                        @foreach ($courses->unique('name')->sortBy('name') as $suggestedCourse)
                                                            <option
                                                                value="{{ $suggestedCourse->name }}"
                                                                @selected($course->name === $suggestedCourse->name)>
                                                                {{ $suggestedCourse->name }}
                                                            </option>
                                                        @endforeach
                                                        <option value="__custom__">＋ Escribir otro nombre...</option>
                                                    </select>

                                                    <input
                                                        class="input edit-name-custom"
                                                        id="edit_name_custom_{{ $course->id }}"
                                                        type="text"
                                                        maxlength="120"
                                                        placeholder="Escriba el nombre de la unidad didáctica"
                                                        hidden
                                                        disabled>
                                                </div>

                                                <div class="field">
                                                    <label
                                                        class="field-label"
                                                        for="edit_code_{{ $course->id }}">
                                                        Código
                                                    </label>

                                                    <input
                                                        class="input"
                                                        id="edit_code_{{ $course->id }}"
                                                        name="code"
                                                        value="{{ $course->code }}"
                                                        maxlength="20"
                                                        required>
                                                </div>

                                                <div class="form-grid">
                                                    <div class="field">
                                                        <label
                                                            class="field-label"
                                                            for="edit_hours_{{ $course->id }}">
                                                            Horas totales
                                                        </label>

                                                        <input
                                                            class="input"
                                                            id="edit_hours_{{ $course->id }}"
                                                            name="total_hours"
                                                            type="number"
                                                            value="{{ $course->total_hours }}"
                                                            min="1"
                                                            max="65535"
                                                            required>
                                                    </div>

                                                    <div class="field">
                                                        <label
                                                            class="field-label"
                                                            for="edit_credits_{{ $course->id }}">
                                                            Créditos
                                                        </label>

                                                        <input
                                                            class="input"
                                                            id="edit_credits_{{ $course->id }}"
                                                            name="credits"
                                                            type="number"
                                                            value="{{ $course->credits }}"
                                                            min="1"
                                                            max="255"
                                                            required>
                                                    </div>
                                                </div>

                                                <div class="edit-modal-actions">
                                                    <button
                                                        type="button"
                                                        class="btn btn-secondary"
                                                        onclick="this.closest('details').open = false;">
                                                        Cancelar
                                                    </button>

                                                    <button
                                                        type="submit"
                                                        class="btn btn-primary">
                                                        Guardar cambios
                                                    </button>
                                                </div>

                                            </form>
                                        </div>
                                    </details>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="empty-state">
                                    No hay unidades didácticas registradas
                                    en tus programas asignados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Formulario para registrar unidad didáctica --}}
    <div class="card">
        <div class="card-body">

            <h2 class="card-title">
                Registrar unidad didáctica
            </h2>

            @if ($programs->isEmpty())
                <div class="section-alert section-alert-error">
                    <div>
                        <strong>No tienes programas asignados</strong>
                        Solicita al Administrador que te asigne un programa
                        antes de registrar unidades didácticas.
                    </div>
                </div>
            @else

                <form
                    method="POST"
                    action="{{ route('coordinator.courses.store') }}">

                    @csrf

                    <div class="field">
                        <label class="field-label" for="program_id">
                            Programa de estudios
                        </label>

                        <select
                            class="select"
                            id="program_id"
                            name="program_id"
                            required>

                            <option value="">
                                Seleccione un programa
                            </option>

                            @foreach ($programs as $program)
                                <option
                                    value="{{ $program->id }}"
                                    @selected(old('program_id') == $program->id)>
                                    {{ $program->code }} — {{ $program->name }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="field">
                        <label class="field-label" for="name">
                            Nombre de la unidad didáctica
                        </label>

                        <input
                            class="input"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            maxlength="120"
                            placeholder="Ejemplo: Redes de computadoras"
                            required>
                    </div>

                    <div class="field">
                        <label class="field-label" for="code">
                            Código
                        </label>

                        <input
                            class="input"
                            id="code"
                            name="code"
                            value="{{ old('code') }}"
                            maxlength="20"
                            placeholder="Ejemplo: RC-501"
                            required>
                    </div>

                    <div class="form-grid">
                        <div class="field">
                            <label class="field-label" for="total_hours">
                                Horas totales
                            </label>

                            <input
                                class="input"
                                id="total_hours"
                                name="total_hours"
                                type="number"
                                value="{{ old('total_hours') }}"
                                min="1"
                                max="65535"
                                placeholder="120"
                                required>
                        </div>

                        <div class="field">
                            <label class="field-label" for="credits">
                                Créditos
                            </label>

                            <input
                                class="input"
                                id="credits"
                                name="credits"
                                type="number"
                                value="{{ old('credits') }}"
                                min="1"
                                max="255"
                                placeholder="4"
                                required>
                        </div>
                    </div>

                    <button
                        type="submit"
                        class="btn btn-primary">
                        Registrar unidad didáctica
                    </button>

                </form>
            @endif

        </div>
    </div>

</div>



<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.coordinator-courses .edit-modal').forEach(function (details) {
        const panel = details.querySelector(':scope > .pop-panel');
        if (!panel || details.dataset.dragReady === '1') return;
        details.dataset.dragReady = '1';

        let dragging = false;
        let activePointerId = null;
        let startX = 0;
        let startY = 0;
        let startLeft = 0;
        let startTop = 0;

        details.addEventListener('toggle', function () {
            if (!details.open) {
                dragging = false;
                activePointerId = null;
                panel.classList.remove('is-dragging');
                panel.style.left = '50%';
                panel.style.top = '50%';
                panel.style.transform = 'translate(-50%, -50%)';
                return;
            }
            panel.style.left = '50%';
            panel.style.top = '50%';
            panel.style.transform = 'translate(-50%, -50%)';
        });

        // Arrastre desde cualquier espacio libre del cuadro, sin bloquear controles.
        panel.addEventListener('pointerdown', function (event) {
            if (!details.open || event.button !== 0) return;
            if (event.target.closest('input, select, option, textarea, button, a, summary, label, [contenteditable="true"]')) return;

            const rect = panel.getBoundingClientRect();
            dragging = true;
            activePointerId = event.pointerId;
            startX = event.clientX;
            startY = event.clientY;
            startLeft = rect.left;
            startTop = rect.top;

            panel.style.left = rect.left + 'px';
            panel.style.top = rect.top + 'px';
            panel.style.transform = 'none';
            panel.classList.add('is-dragging');
            try { panel.setPointerCapture(event.pointerId); } catch (error) {}
            event.preventDefault();
        });

        panel.addEventListener('pointermove', function (event) {
            if (!dragging || event.pointerId !== activePointerId) return;
            const rect = panel.getBoundingClientRect();
            const maxLeft = Math.max(0, window.innerWidth - rect.width);
            const maxTop = Math.max(0, window.innerHeight - rect.height);
            const left = Math.min(maxLeft, Math.max(0, startLeft + event.clientX - startX));
            const top = Math.min(maxTop, Math.max(0, startTop + event.clientY - startY));
            panel.style.left = left + 'px';
            panel.style.top = top + 'px';
        });

        function stopDragging(event) {
            if (!dragging || (event && event.pointerId !== activePointerId)) return;
            dragging = false;
            activePointerId = null;
            panel.classList.remove('is-dragging');
        }
        panel.addEventListener('pointerup', stopDragging);
        panel.addEventListener('pointercancel', stopDragging);
        window.addEventListener('blur', function () { stopDragging(); });
    });
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.edit-name-select').forEach(function (select) {
        const customInput = document.getElementById(select.dataset.customInput);
        if (!customInput) return;

        select.addEventListener('change', function () {
            const useCustomName = select.value === '__custom__';
            customInput.hidden = !useCustomName;
            customInput.disabled = !useCustomName;
            customInput.required = useCustomName;
            select.disabled = useCustomName;

            if (useCustomName) {
                select.removeAttribute('name');
                customInput.setAttribute('name', 'name');
                customInput.focus();
            } else {
                customInput.removeAttribute('name');
                select.setAttribute('name', 'name');
                customInput.value = '';
            }
        });
    });
});
</script>

@endsection
