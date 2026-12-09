@extends('teacher.attendance.interfaces.frame', ['interfaceTitle' => 'Justificación de faltas'])
@section('title', 'Justificación de faltas')
@section('attendance-content')
<form method="GET" class="attendance-card attendance-filter-bar">
    <input type="hidden" name="curso" value="{{ $offering->id }}">
    <label class="attendance-field"><span>Falta injustificada</span><select name="falta">
        @foreach ($pending as $item)<option value="{{ $item->id }}" @selected($item->id === $selectedRecord?->id)>{{ $item->enrollment->student->full_name }} · Sesión {{ $item->session->number }} · {{ $item->session->date->format('d/m/Y') }}</option>@endforeach
    </select></label><button class="attendance-button attendance-button-light">Seleccionar falta</button>
</form>
@if ($selectedRecord)
<form method="POST" enctype="multipart/form-data" action="{{ route('teacher.attendance.justify', $selectedRecord) }}" class="attendance-card attendance-narrow-card" data-justification-form>@csrf @method('PUT')
    <h2>Justificar FI de {{ $selectedRecord->enrollment->student->full_name }}</h2>
    <p>Sesión {{ $selectedRecord->session->number }} · {{ $selectedRecord->session->date->format('d/m/Y') }}</p>
    <div class="attendance-form-grid">
        <label class="attendance-field"><span>Motivo</span><textarea name="justification" maxlength="255" required>{{ old('justification') }}</textarea></label>
        <label class="attendance-field"><span>Número de documento</span><input name="justification_document_number" maxlength="80" value="{{ old('justification_document_number') }}" required></label>
        <label class="attendance-field"><span>Archivo adjunto (opcional)</span><input type="file" name="attachment" accept=".pdf,.jpg,.jpeg,.png" data-justification-file><small>Formatos permitidos: PDF, JPG o PNG (máx. 5 MB).</small></label>
    </div>
    <div class="attendance-alert" data-form-alert hidden></div>
    <p>Al guardar, la falta cambia de FI a FJ y se actualiza el consolidado. El archivo se almacena de forma privada.</p>
    <button class="attendance-button attendance-button-primary">Guardar justificación</button>
</form>
@else <div class="empty">No hay faltas injustificadas pendientes en este curso.</div> @endif
@endsection
