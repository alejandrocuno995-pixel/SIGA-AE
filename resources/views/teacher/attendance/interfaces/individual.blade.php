@extends('teacher.attendance.interfaces.frame', ['interfaceTitle' => 'Consulta individual de asistencia'])
@section('title', 'Consulta individual de asistencia')
@section('attendance-content')
<p class="attendance-readonly">Solo lectura. Selecciona un estudiante del curso para consultar su historial.</p>
<form method="GET" class="attendance-card attendance-filter-bar"><input type="hidden" name="curso" value="{{ $offering->id }}">
    <label class="attendance-field"><span>Estudiante</span><select name="matricula">
        @foreach ($enrollments as $item)<option value="{{ $item->id }}" @selected($item->id === $selectedEnrollment?->id)>{{ $item->student->academic_identifier }} · {{ $item->student->full_name }}</option>@endforeach
    </select></label><button class="attendance-button attendance-button-primary">Consultar estudiante</button>
</form>
@if ($selectedEnrollment)
<div class="attendance-stat-grid">
    <article class="attendance-stat"><span>Asistencia (P + T)</span><strong>{{ number_format($individualStats['total'] ? 100 * ($individualStats['p'] + $individualStats['t']) / $individualStats['total'] : 0, 2) }}%</strong></article>
    <article class="attendance-stat"><span>Faltas injustificadas</span><strong>{{ number_format($individualStats['fi_percent'], 2) }}%</strong></article>
    <article class="attendance-stat"><span>Situación</span><strong>{{ $individualStats['situation'] }}</strong></article>
</div>
<section class="attendance-card"><h2>Historial de {{ $selectedEnrollment->student->full_name }}</h2>
<div class="attendance-table-wrap"><table class="attendance-table"><thead><tr><th>Sesión</th><th>Fecha</th><th>Tema</th><th>Estado</th><th>Sustento</th></tr></thead><tbody>
    @forelse ($history as $record)<tr><td>{{ $record->session->number }}</td><td>{{ $record->session->date->format('d/m/Y') }}</td><td>{{ $record->session->topic }}</td><td>{{ $record->status }}</td><td>{{ $record->justification ?? '—' }} {{ $record->justification_document_number }}
        @if ($record->justification_attachment_path)<a href="{{ route('attendance.attachment', $record) }}">Descargar sustento</a>@endif
    </td></tr>@empty <tr><td colspan="5">Sin registros de asistencia.</td></tr>@endforelse
</tbody></table></div></section>
@else <div class="empty">No hay estudiantes matriculados.</div> @endif
@endsection
