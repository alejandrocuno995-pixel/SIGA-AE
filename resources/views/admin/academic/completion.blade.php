<section id="matricula-masiva" class="card mt-18"><div class="card-body">
    <h2 class="card-title">Matrícula masiva</h2>
    <p class="muted">Selecciona un curso y varios estudiantes. Si alguno ya tiene matrícula, se rechazará el lote completo para que revises la selección.</p>
    <form method="POST" action="{{ route('admin.academic.enrollments.bulk') }}">@csrf
        <label class="field-label" for="bulk-course">Curso abierto</label>
        <select class="select" id="bulk-course" name="course_offering_id" required>
            @foreach ($offerings as $item)<option value="{{ $item->id }}">{{ $item->label }}</option>@endforeach
        </select>
        <fieldset class="mt-16"><legend>Estudiantes activos</legend>
            @foreach ($students->where('status', 'activo') as $item)
                <label class="field"><input type="checkbox" name="student_ids[]" value="{{ $item->id }}"> {{ $item->username }} · {{ $item->full_name }}</label>
            @endforeach
        </fieldset>
        <button class="btn btn-primary mt-16">Matricular seleccionados</button>
    </form>
</div></section>
<section id="plazos-notas" class="card mt-18"><div class="card-body">
    <h2 class="card-title">Plazos de registro de notas</h2>
    <p class="muted">El docente dispone de un día adicional por cada plazo que autorices. Los cambios requieren motivo y quedan registrados. Las fechas incluyen el día de inicio y el día de cierre. Déjalas vacías para mantener el registro habilitado sin límite de fechas. Desmarca la casilla para cerrar el registro.</p>
    @foreach ($offerings as $item)
    <details class="mt-16"><summary>{{ $item->label }} · {{ $item->gradesAreOpen() ? 'Abierto' : 'Cerrado' }}</summary>
        <form method="POST" action="{{ route('admin.academic.grading.update', $item) }}">@csrf @method('PUT')
            <input type="hidden" name="grading_enabled" value="0">
            <label class="field"><input type="checkbox" name="grading_enabled" value="1" @checked($item->grading_enabled)> Habilitar registro de notas</label>
            <label class="field-label" for="grading-start-{{ $item->id }}">Desde</label>
            <input class="input" type="date" id="grading-start-{{ $item->id }}" name="grading_starts_on" value="{{ $item->grading_starts_on?->toDateString() }}">
            <label class="field-label" for="grading-end-{{ $item->id }}">Hasta</label>
            <input class="input" type="date" id="grading-end-{{ $item->id }}" name="grading_ends_on" value="{{ $item->grading_ends_on?->toDateString() }}">
            <label class="field-label mt-16" for="grading-reason-{{ $item->id }}">Motivo del cambio de plazo</label>
            <textarea id="grading-reason-{{ $item->id }}" name="reason" class="input" minlength="5" maxlength="500" required></textarea>
            @if ($item->grading_teacher_extended_at)<p>El docente utilizó el día adicional el {{ $item->grading_teacher_extended_at->format('d/m/Y H:i') }}.</p>@endif
            <button class="btn btn-secondary mt-16">Guardar plazo</button>
        </form>
    </details>
    @endforeach
</div></section>

@include('admin.academic.deadline-requests')
