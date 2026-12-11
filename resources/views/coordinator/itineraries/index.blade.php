@extends('layouts.app')

@section('title', 'Gestión de itinerarios')

@section('content')
<style>
    .coordinator-itineraries .page-head{display:flex;justify-content:space-between;align-items:center;gap:16px;margin-bottom:22px}
    .coordinator-itineraries .page-title{margin:0}
    .coordinator-itineraries .page-lead{margin-top:6px;color:#6b7280}
    .coordinator-itineraries .card{background:#fff;border:1px solid #e5e7eb;border-radius:14px;box-shadow:0 3px 12px rgba(15,23,42,.04);margin-bottom:20px}
    .coordinator-itineraries .card-body{padding:22px}
    .coordinator-itineraries .card-title{margin:0 0 18px;font-size:18px;font-weight:700;color:#111827}
    .coordinator-itineraries .card-title-sm{margin:0 0 14px;font-size:15px;font-weight:700;color:#1f2937}
    .coordinator-itineraries .table-wrap{width:100%;overflow-x:auto}
    .coordinator-itineraries .table{width:100%;border-collapse:collapse;margin-bottom:0}
    .coordinator-itineraries .table th,.coordinator-itineraries .table td{padding:12px 10px;border-bottom:1px solid #e5e7eb;text-align:left;white-space:nowrap;vertical-align:middle}
    .coordinator-itineraries .table th{background:#f8fafc;color:#475569;font-size:12px;text-transform:uppercase;letter-spacing:.03em}
    .coordinator-itineraries .table td{color:#374151;font-size:13px}
    .coordinator-itineraries .table tbody tr:hover{background:#f9fafb}
    .coordinator-itineraries .num{text-align:center!important}
    .coordinator-itineraries .actions{text-align:right!important}
    .coordinator-itineraries .field{margin-bottom:15px}
    .coordinator-itineraries .field-label{display:block;margin-bottom:7px;color:#374151;font-size:13px;font-weight:600}
    .coordinator-itineraries .input,.coordinator-itineraries .select{width:100%;min-height:44px;box-sizing:border-box;padding:10px 13px;border:1px solid #d1d5db;border-radius:9px;background-color:#fff;color:#1f2937;font-size:14px}
    /* Flecha desplegable visible en los select */
    .coordinator-itineraries select.select{appearance:none;-webkit-appearance:none;-moz-appearance:none;padding-right:42px;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%23475569' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 14px center;background-size:16px}
    .coordinator-itineraries .input:focus,.coordinator-itineraries .select:focus{outline:none;border-color:#64748b;box-shadow:0 0 0 3px rgba(100,116,139,.13)}
    .coordinator-itineraries .form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}
    .coordinator-itineraries .btn{display:inline-flex;justify-content:center;align-items:center;min-height:40px;padding:9px 16px;border:0;border-radius:8px;font-size:13px;font-weight:600;text-decoration:none;cursor:pointer}
    .coordinator-itineraries .btn-primary{background:#111827;color:#fff}
    .coordinator-itineraries .btn-primary:hover{background:#374151;color:#fff}
    .coordinator-itineraries .btn-secondary{background:#f3f4f6;color:#374151}
    .coordinator-itineraries .btn-secondary:hover{background:#e5e7eb;color:#374151}
    .coordinator-itineraries .btn-link{padding:5px 8px;border:0;background:transparent;color:#2563eb;font-size:13px;font-weight:600;cursor:pointer}
    .coordinator-itineraries .muted{color:#6b7280!important}
    .coordinator-itineraries .badge{display:inline-block;padding:5px 9px;border-radius:20px;background:#eff6ff;color:#1d4ed8;font-size:11px;font-weight:700}
    .coordinator-itineraries .section-alert{display:flex;align-items:flex-start;gap:10px;margin:14px 0 18px;padding:13px 15px;border:1px solid;border-radius:10px;font-size:13px;line-height:1.5}
    .coordinator-itineraries .section-alert strong{display:block;margin-bottom:3px}
    .coordinator-itineraries .section-alert-success{color:#166534;background:#f0fdf4;border-color:#bbf7d0}
    .coordinator-itineraries .section-alert-error{color:#991b1b;background:#fef2f2;border-color:#fecaca}
    .coordinator-itineraries .pop{position:relative}
    .coordinator-itineraries .pop>summary{list-style:none;cursor:pointer}
    .coordinator-itineraries .pop>summary::-webkit-details-marker{display:none}
    .coordinator-itineraries .pop-panel{position:absolute;top:35px;right:0;z-index:50;width:min(440px,calc(100vw - 40px));padding:20px;border:1px solid #e5e7eb;border-radius:12px;background:#fff;box-shadow:0 15px 40px rgba(15,23,42,.16)}
    .coordinator-itineraries .edit-modal[open]>.pop-panel{position:fixed;top:50%;left:50%;right:auto;transform:translate(-50%,-50%);width:min(620px,calc(100vw - 32px));max-height:calc(100vh - 40px);overflow-y:auto;box-sizing:border-box;padding:30px;border-radius:16px;box-shadow:0 0 0 100vmax rgba(15,23,42,.48),0 20px 60px rgba(15,23,42,.20);cursor:grab;touch-action:pan-y}
    .coordinator-itineraries .edit-modal[open]>.pop-panel.is-dragging{cursor:grabbing;user-select:none}
    .coordinator-itineraries .edit-modal[open]>.pop-panel .edit-modal-header{cursor:inherit}
    .coordinator-itineraries .edit-modal-header{display:flex;align-items:center;justify-content:space-between;gap:15px;cursor:grab;user-select:none;touch-action:none}
    .coordinator-itineraries .edit-modal-header:active{cursor:grabbing}
    .coordinator-itineraries .edit-modal-header button{cursor:pointer}
    .coordinator-itineraries .edit-modal-title{margin:0;color:#111827;font-size:21px;font-weight:700}
    .coordinator-itineraries .edit-modal-description{margin:10px 0 22px;color:#6b7280;font-size:13px}
    .coordinator-itineraries .edit-modal-close{width:36px;height:36px;border:0;border-radius:50%;background:#f3f4f6;color:#374151;font-size:25px;cursor:pointer}
    .coordinator-itineraries .edit-modal-actions{display:flex;justify-content:flex-end;gap:10px;margin-top:22px}
    .coordinator-itineraries .program-list{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:18px}
    .coordinator-itineraries .program-block{margin-bottom:24px}
    .coordinator-itineraries .program-heading{display:flex;align-items:center;flex-wrap:wrap;gap:8px;margin-bottom:14px;color:#111827;font-size:15px;font-weight:700}
    .coordinator-itineraries .semester-heading{margin:14px 0 8px}
    .coordinator-itineraries .semester-badge{display:inline-block;padding:5px 10px;border-radius:20px;background:#eff6ff;color:#1d4ed8;font-size:11px;font-weight:700}
    .coordinator-itineraries .position-badge{display:inline-flex;justify-content:center;align-items:center;width:28px;height:28px;border-radius:50%;background:#f3f4f6;color:#374151;font-weight:700}
    .coordinator-itineraries .empty-state{padding:28px 15px;color:#6b7280;text-align:center}
    @media(max-width:700px){.coordinator-itineraries .card-body{padding:16px}.coordinator-itineraries .form-grid{grid-template-columns:1fr;gap:0}.coordinator-itineraries .page-head{align-items:flex-start;flex-direction:column}.coordinator-itineraries .edit-modal[open]>.pop-panel{padding:22px 18px}}
</style>

<div class="coordinator-itineraries">
    <div class="page-head">
        <div>
            <h1 class="page-title">Gestión de itinerarios</h1>
            <p class="page-lead">Organiza y consulta las unidades didácticas de tus programas asignados por semestre.</p>
        </div>
    </div>

    {{-- Mensajes de operación --}}
    @if(session('status') || session('success'))
        <div class="section-alert section-alert-success" role="status">
            <div><strong>Operación realizada</strong>{{ session('status') ?? session('success') }}</div>
        </div>
    @endif

    @if($errors->any())
        <div class="section-alert section-alert-error" role="alert">
            <div>
                <strong>No se pudo completar la operación</strong>
                <ul style="margin:5px 0 0 18px;padding:0">
                    @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- Programas asignados --}}
    <div class="card">
        <div class="card-body">
            <h2 class="card-title">Mis programas asignados</h2>
            <div class="program-list">
                @forelse($programs as $program)
                    <span class="badge">{{ $program->code ?? '' }}{{ $program->code ? ' — ' : '' }}{{ $program->name }}</span>
                @empty
                    <p class="muted">No tienes programas de estudios asignados.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Listado de itinerarios --}}
    <div class="card">
        <div class="card-body">
            <div style="display:flex;align-items:center;justify-content:space-between;gap:15px;margin-bottom:18px;flex-wrap:wrap">
                <h2 class="card-title" style="margin:0">Unidades didácticas registradas</h2>
                <span class="badge">Total: {{ $itineraries->count() }}</span>
            </div>

            @forelse($programs as $program)
                @php($programItineraries = $itineraries->where('program_id', $program->id))
                <div class="program-block">
                    <div class="program-heading">
                        <span>{{ $program->code ?? '' }}{{ $program->code ? ' — ' : '' }}{{ $program->name }}</span>
                        <span class="badge">{{ $programItineraries->count() }} unidades</span>
                    </div>

                    @if($programItineraries->isNotEmpty())
                        @foreach($programItineraries->groupBy('semester') as $semester => $items)
                            <h3 class="semester-heading"><span class="semester-badge">{{ $semester }} SEMESTRE</span></h3>
                            <div class="table-wrap">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th class="num">Orden</th>
                                            <th>Código</th>
                                            <th>Unidad didáctica</th>
                                            <th class="num">Horas</th>
                                            <th class="num">Créditos</th>
                                            <th class="actions">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($items->sortBy('position') as $item)
                                            <tr>
                                                <td class="num"><span class="position-badge">{{ $item->position }}</span></td>
                                                <td>{{ $item->course->code ?? '—' }}</td>
                                                <td><strong>{{ $item->course->name ?? 'Unidad no disponible' }}</strong></td>
                                                <td class="num">{{ $item->course->total_hours ?? '—' }}</td>
                                                <td class="num">{{ $item->course->credits ?? '—' }}</td>
                                                <td class="actions">
                                                    <details class="pop edit-modal">
                                                        <summary class="btn-link">Editar</summary>
                                                        <div class="pop-panel">
                                                            <div class="edit-modal-header">
                                                                <h3 class="edit-modal-title">Editar itinerario</h3>
                                                                <button type="button" class="edit-modal-close" aria-label="Cerrar ventana" onclick="this.closest('details').open=false">&times;</button>
                                                            </div>
                                                            <p class="edit-modal-description">Modifica el programa, la unidad didáctica, el semestre o el orden y guarda los cambios.</p>
                                                            <form method="POST" action="{{ route('coordinator.itineraries.update', $item->id) }}" class="edit-form">
                                                                @csrf
                                                                @method('PUT')
                                                                <div class="field">
                                                                    <label class="field-label" for="edit_program_{{ $item->id }}">Programa de estudios</label>
                                                                    <select id="edit_program_{{ $item->id }}" name="program_id" class="select edit-program" required>
                                                                        @foreach($programs as $editProgram)
                                                                            <option value="{{ $editProgram->id }}" @selected($item->program_id == $editProgram->id)>{{ $editProgram->name }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                                <div class="field">
                                                                    <label class="field-label" for="edit_course_{{ $item->id }}">Unidad didáctica</label>
                                                                    <select id="edit_course_{{ $item->id }}" name="course_id" class="select edit-course" required>
                                                                        @foreach($programs as $editProgram)
                                                                            @foreach($editProgram->courses as $course)
                                                                                <option value="{{ $course->id }}" data-program="{{ $editProgram->id }}" @selected($item->course_id == $course->id)>{{ $course->name }} ({{ $course->code }})</option>
                                                                            @endforeach
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                                <div class="form-grid">
                                                                    <div class="field">
                                                                        <label class="field-label" for="edit_semester_{{ $item->id }}">Semestre</label>
                                                                        <select id="edit_semester_{{ $item->id }}" name="semester" class="select" required>
                                                                            @foreach(['I','II','III','IV','V','VI'] as $editSemester)
                                                                                <option value="{{ $editSemester }}" @selected($item->semester == $editSemester)>{{ $editSemester }} Semestre</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                    <div class="field">
                                                                        <label class="field-label" for="edit_position_{{ $item->id }}">Orden de la unidad</label>
                                                                        <input id="edit_position_{{ $item->id }}" type="number" name="position" class="input" min="1" max="65535" value="{{ $item->position }}" required>
                                                                    </div>
                                                                </div>
                                                                <div class="edit-modal-actions">
                                                                    <button type="button" class="btn btn-secondary" onclick="this.closest('details').open=false">Cancelar</button>
                                                                    <button type="submit" class="btn btn-primary">Guardar cambios</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </details>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endforeach
                    @else
                        <div class="empty-state">Todavía no hay unidades didácticas registradas en el itinerario de este programa.</div>
                    @endif
                </div>
            @empty
                <div class="empty-state">No tienes programas de estudios asignados.</div>
            @endforelse
        </div>
    </div>

    {{-- Formulario de registro, siguiendo la pestaña Unidades didácticas --}}
    <div class="card">
        <div class="card-body">
            <h2 class="card-title">Agregar unidad didáctica al itinerario</h2>
            @if($programs->isEmpty())
                <div class="section-alert section-alert-error">
                    <div><strong>No tienes programas asignados</strong>Solicita al Administrador que te asigne un programa antes de registrar unidades en el itinerario.</div>
                </div>
            @else
                <form method="POST" action="{{ route('coordinator.itineraries.store') }}">
                    @csrf
                    <div class="field">
                        <label class="field-label" for="create_program_id">Programa de estudios</label>
                        <select name="program_id" id="create_program_id" class="select" required>
                            <option value="">Seleccione un programa</option>
                            @foreach($programs as $program)
                                <option value="{{ $program->id }}" @selected(old('program_id') == $program->id)>{{ $program->code ?? '' }}{{ $program->code ? ' — ' : '' }}{{ $program->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field">
                        <label class="field-label" for="create_course_id">Unidad didáctica</label>
                        <select name="course_id" id="create_course_id" class="select" required>
                            <option value="">Seleccione primero un programa</option>
                            @foreach($programs as $program)
                                @foreach($program->courses as $course)
                                    <option value="{{ $course->id }}" data-program="{{ $program->id }}" @selected(old('course_id') == $course->id)>{{ $course->name }} ({{ $course->code }})</option>
                                @endforeach
                            @endforeach
                        </select>
                    </div>
                    <div class="form-grid">
                        <div class="field">
                            <label class="field-label" for="create_semester">Semestre</label>
                            <select name="semester" id="create_semester" class="select" required>
                                <option value="">Seleccione semestre</option>
                                @foreach(['I','II','III','IV','V','VI'] as $semester)
                                    <option value="{{ $semester }}" @selected(old('semester') == $semester)>{{ $semester }} Semestre</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field">
                            <label class="field-label" for="create_position">Orden de la unidad</label>
                            <input type="number" name="position" id="create_position" class="input" min="1" max="65535" value="{{ old('position', 1) }}" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Agregar al itinerario</button>
                </form>
            @endif
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Permite mover la ventana desde cualquier zona libre del cuadro.
    // Los campos y botones quedan excluidos para que sigan funcionando normalmente.
    document.querySelectorAll('.edit-modal').forEach(function (modal) {
        const panel = modal.querySelector('.pop-panel');
        if (!panel) return;

        let dragging = false;
        let startX = 0;
        let startY = 0;
        let startLeft = 0;
        let startTop = 0;

        panel.addEventListener('pointerdown', function (event) {
            if (!modal.open || event.button !== 0) return;
            if (event.target.closest('input, select, textarea, button, a, label, option')) return;

            const rect = panel.getBoundingClientRect();
            dragging = true;
            startX = event.clientX;
            startY = event.clientY;
            startLeft = rect.left;
            startTop = rect.top;

            panel.style.left = rect.left + 'px';
            panel.style.top = rect.top + 'px';
            panel.style.right = 'auto';
            panel.style.transform = 'none';
            panel.classList.add('is-dragging');
            panel.setPointerCapture(event.pointerId);
            event.preventDefault();
        });

        panel.addEventListener('pointermove', function (event) {
            if (!dragging) return;
            const rect = panel.getBoundingClientRect();
            const maxLeft = Math.max(8, window.innerWidth - rect.width - 8);
            const maxTop = Math.max(8, window.innerHeight - rect.height - 8);
            const nextLeft = Math.min(maxLeft, Math.max(8, startLeft + event.clientX - startX));
            const nextTop = Math.min(maxTop, Math.max(8, startTop + event.clientY - startY));
            panel.style.left = nextLeft + 'px';
            panel.style.top = nextTop + 'px';
        });

        function stopDragging() {
            dragging = false;
            panel.classList.remove('is-dragging');
        }
        panel.addEventListener('pointerup', stopDragging);
        panel.addEventListener('pointercancel', stopDragging);
        panel.addEventListener('lostpointercapture', stopDragging);

        // Al cerrar, la próxima apertura vuelve al centro.
        modal.addEventListener('toggle', function () {
            if (!modal.open) {
                stopDragging();
                panel.style.left = '';
                panel.style.top = '';
                panel.style.right = '';
                panel.style.transform = '';
            }
        });
    });

    function filterCourses(programSelect, courseSelect, resetInvalidSelection = true) {
        if (!programSelect || !courseSelect) return;
        const programId = programSelect.value;
        let selectedOptionIsValid = false;
        Array.from(courseSelect.options).forEach(function (option) {
            if (option.value === '') {
                option.disabled = false;
                option.hidden = false;
                return;
            }
            const belongsToProgram = option.dataset.program === programId;
            option.disabled = !belongsToProgram;
            option.hidden = !belongsToProgram;
            if (option.selected && belongsToProgram) selectedOptionIsValid = true;
        });
        if (resetInvalidSelection && !selectedOptionIsValid) courseSelect.value = '';
    }

    const createProgram = document.getElementById('create_program_id');
    const createCourse = document.getElementById('create_course_id');
    if (createProgram && createCourse) {
        createProgram.addEventListener('change', function () {
            filterCourses(createProgram, createCourse, true);
        });
        filterCourses(createProgram, createCourse, true);
    }

    document.querySelectorAll('.edit-form').forEach(function (form) {
        const programSelect = form.querySelector('.edit-program');
        const courseSelect = form.querySelector('.edit-course');
        if (!programSelect || !courseSelect) return;
        programSelect.addEventListener('change', function () {
            filterCourses(programSelect, courseSelect, true);
        });
        filterCourses(programSelect, courseSelect, false);
        form.addEventListener('submit', function (event) {
            const selectedCourse = courseSelect.options[courseSelect.selectedIndex];
            if (!selectedCourse || selectedCourse.value === '' || selectedCourse.disabled) {
                event.preventDefault();
                alert('Seleccione una unidad didáctica que pertenezca al programa elegido.');
                courseSelect.focus();
            }
        });
    });
});
</script>
@endsection
