@extends('teacher.attendance.interfaces.frame', ['interfaceTitle' => 'Sesión y pase de lista'])
@section('title', 'Sesión y pase de lista')
@section('attendance-content')
<section class="attendance-card"><h2>Datos de la sesión</h2>
    <form method="POST" action="{{ route('teacher.attendance.sessions.store') }}" class="attendance-form-grid">@csrf
        <input type="hidden" name="course_offering_id" value="{{ $offering->id }}">
        <label class="attendance-field"><span>Número de sesión</span><input name="number" type="number" min="1" max="65535" value="{{ ($sessions->max('number') ?? 0) + 1 }}" required></label>
        <label class="attendance-field"><span>Fecha</span><input name="date" type="date" value="{{ today()->toDateString() }}" required></label>
        <label class="attendance-field"><span>Tema</span><input name="topic" maxlength="120"></label>
        <button class="attendance-button attendance-button-primary">Registrar sesión</button>
    </form>
</section>
<form method="GET" class="attendance-card attendance-filter-bar">
    <input type="hidden" name="curso" value="{{ $offering->id }}">
    <label class="attendance-field"><span>Sesión registrada</span><select name="sesion">
        @foreach ($sessions as $item)<option value="{{ $item->id }}" @selected($item->id === $session?->id)>Sesión {{ $item->number }} · {{ $item->date->format('d/m/Y') }}</option>@endforeach
    </select></label><button class="attendance-button attendance-button-light">Ver sesión</button>
</form>
@if ($session)
<form method="POST" action="{{ route('teacher.attendance.records.update', $session) }}" class="attendance-card" data-attendance-form>@csrf @method('PUT')
    <div class="attendance-card-head"><h2>Sesión {{ $session->number }} · {{ $session->date->format('d/m/Y') }}</h2><button type="button" class="attendance-button attendance-button-light" data-mark-all>Marcar todos presentes</button></div>
    <p>{{ $session->topic }}</p>
    <div class="attendance-table-wrap"><table class="attendance-table"><thead><tr><th>Código</th><th>Estudiante</th><th>Estado (P / T / FI / FJ)</th></tr></thead><tbody>
    @forelse ($enrollments as $enrollment)
        @php $current = $records->get($enrollment->id)?->status ?? 'P'; @endphp
        <tr><td>{{ $enrollment->student->academic_identifier }}</td><td>{{ $enrollment->student->full_name }}</td><td>
            <input data-student-status type="hidden" name="statuses[{{ $enrollment->id }}]" value="{{ $current }}">
            <div class="attendance-status-options" role="group" aria-label="Estado de {{ $enrollment->student->full_name }}">
                @foreach ($statuses as $code => $label)<button type="button" data-status-option="{{ $code }}" aria-pressed="{{ $current === $code ? 'true' : 'false' }}" title="{{ $label }}" @class(['is-selected' => $current === $code, 'attendance-state-'.$code => $current === $code])>{{ $code }}</button>@endforeach
            </div>
        </td></tr>
    @empty <tr><td colspan="3">No hay estudiantes matriculados.</td></tr> @endforelse
    </tbody></table></div>
    <div class="attendance-alert" data-form-alert hidden></div>
    <button class="attendance-button attendance-button-primary">Guardar asistencia</button>
</form>
@else <div class="empty">Registra una sesión para tomar asistencia.</div> @endif
@endsection
