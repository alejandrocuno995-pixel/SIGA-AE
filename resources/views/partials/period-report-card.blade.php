<h2>Boleta de notas · {{ $period?->name }}</h2>
<p><strong>Estudiante:</strong> {{ $student->full_name }}<br><strong>Código:</strong> {{ $student->academic_identifier }}</p>
<table class="doc-table"><thead><tr><th>Unidad didáctica</th><th>Créditos</th><th>Promedio</th><th>Nota final</th><th>Condición</th><th>Matrícula</th></tr></thead><tbody>
    @foreach ($rows as $row)
    <tr><td>{{ $row['enrollment']->offering->course->name }}<br><small>{{ $row['enrollment']->offering->course->program->name }}</small></td>
        <td>{{ $row['enrollment']->offering->course->credits }}</td>
        <td>{{ $row['summary']['average'] === null ? '—' : number_format($row['summary']['average'], 2) }}</td>
        <td>{{ $row['summary']['final'] ?? '—' }}</td><td>{{ $row['summary']['condition'] }}</td><td>{{ $row['enrollment']->status }}</td>
    </tr>
    @endforeach
</tbody></table>
@foreach ($rows as $row)
    <h3>{{ $row['enrollment']->offering->course->name }}</h3>
    <p>Docente: {{ $row['enrollment']->offering->teacher->full_name }} · Sección {{ $row['enrollment']->offering->section }} · {{ $row['enrollment']->offering->turn }}</p>
    <table class="doc-table"><thead><tr><th>Evaluación</th><th>Ponderación</th><th>Nota</th></tr></thead><tbody>
    @foreach ($row['enrollment']->offering->evaluations as $item)
        @php $score = $row['enrollment']->grades->firstWhere('evaluation_id', $item->id)?->score; @endphp
        <tr><td>{{ $item->name }}</td><td>{{ $item->type === 'RECUPERACION' ? 'Recuperación' : $item->weight.' %' }}</td><td>{{ $score === null ? '—' : number_format($score, 2) }}</td></tr>
    @endforeach
    </tbody></table>
    <p>Asistencia: P {{ $row['summary']['attendance']['p'] }} · T {{ $row['summary']['attendance']['t'] }} · FI {{ $row['summary']['attendance']['fi'] }} · FJ {{ $row['summary']['attendance']['fj'] }} · FI {{ number_format($row['summary']['attendance']['fi_percent'], 2) }} %.</p>
@endforeach
<p>Escala de notas: 0 a 20. Nota aprobatoria: {{ config('institution.grading.passing') }}. DPI: faltas injustificadas superiores al {{ config('institution.attendance.max_unjustified_percent', 30) }} %.</p>
