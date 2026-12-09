@if (! $offering->gradesAreOpen())
    <div class="notice" role="status">El registro de notas está cerrado. Puedes consultar las notas; solicita al administrador la habilitación del plazo para modificarlas.</div>
@endif
@if ($offering->grading_starts_on && $offering->grading_ends_on)
    <p class="muted small">Plazo de notas: {{ $offering->grading_starts_on->format('d/m/Y') }} al {{ $offering->grading_ends_on->format('d/m/Y') }}.</p>
@endif
