@extends('layouts.app')
@section('title', 'Criterios de evaluación')
@section('content')
    @php
        $total = $criteria->where('is_active', true)->where('is_gradable', true)->where('type', '!=', 'RECUPERACION')->sum('weight');
    @endphp
    <div class="page-head">
        <div><h1 class="page-title">Criterios de evaluación</h1><p class="page-lead">{{ $offering->label }}</p></div>
        <a class="btn btn-secondary" href="{{ route('calificaciones.index', $offering) }}">Registrar calificaciones</a>
    </div>
    <div class="notice">Porcentaje asignado: <strong>{{ number_format($total, 2) }} %</strong>. Los criterios activos y calificables deben sumar 100 % para calcular la nota final. La recuperación no suma porcentaje.</div>
    @include('partials.grading-window')
    <div class="card mt-18"><div class="card-body">
        <h2 class="card-title">{{ $editing ? 'Editar criterio' : 'Agregar criterio' }}</h2>
        <form method="POST" action="{{ $editing ? route('criterios.update', [$offering, $editing]) : route('criterios.store', $offering) }}">
            @csrf
            @if ($editing) @method('PUT') @endif
            <fieldset @disabled(! $offering->gradesAreOpen()) style="border:0;padding:0;margin:0">
            <div class="form-grid">
                <div class="field"><label class="field-label" for="criterion_name">Nombre</label><input id="criterion_name" class="input" name="name" value="{{ old('name', $editing?->name) }}" maxlength="150" required></div>
                <div class="field"><label class="field-label" for="criterion_type">Tipo</label><select id="criterion_type" name="type" class="select" required>
                    @foreach (\App\Models\Evaluation::TYPES as $value => $label)<option value="{{ $value }}" @selected(old('type', $editing?->type ?? 'EVALUACION_CONTINUA') === $value)>{{ $label }}</option>@endforeach
                </select></div>
                <div class="field"><label class="field-label" for="criterion_weight">Porcentaje (%)</label><input id="criterion_weight" name="weight" type="number" class="input" min="0" max="100" step="0.01" value="{{ old('weight', $editing?->weight ?? 0) }}" required><p class="hint">Para recuperación o criterios no calificables se usa 0 %.</p></div>
                <div class="field"><label class="field-label" for="criterion_order">Orden</label><input id="criterion_order" name="sort_order" type="number" class="input" min="1" max="999" value="{{ old('sort_order', $editing?->sort_order ?? ($criteria->max('sort_order') + 1)) }}" required></div>
                <div class="field"><label class="field-label" for="criterion_indicator">Número de indicador (opcional)</label><input id="criterion_indicator" name="indicator_number" type="number" class="input" min="1" max="99" value="{{ old('indicator_number', $editing?->indicator_number) }}"></div>
                <div class="field"><label class="field-label" for="criterion_grade">Número de nota (opcional)</label><input id="criterion_grade" name="grade_number" type="number" class="input" min="1" max="99" value="{{ old('grade_number', $editing?->grade_number) }}"></div>
            </div>
            <div class="field"><input type="hidden" name="is_gradable" value="0"><label><input type="checkbox" name="is_gradable" value="1" @checked(old('is_gradable', $editing?->is_gradable ?? true))> Permite registrar notas</label></div>
            <div class="field"><input type="hidden" name="is_active" value="0"><label><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $editing?->is_active ?? true))> Activo</label></div>
            <div class="form-actions"><button class="btn btn-primary">Guardar criterio</button>@if ($editing)<a class="btn btn-secondary" href="{{ route('criterios.index', $offering) }}">Cancelar edición</a>@endif</div>
            </fieldset>
        </form>
    </div></div>
    <div class="card mt-18"><div class="card-body">
        <h2 class="card-title">Criterios del curso</h2>
        <div class="table-wrap"><table class="table"><thead><tr><th>Orden</th><th>Nombre</th><th>Tipo</th><th>Porcentaje</th><th>Estado</th><th>Acciones</th></tr></thead><tbody>
        @forelse ($criteria as $criterion)
            <tr><td>{{ $criterion->sort_order }}</td><td>{{ $criterion->name }}</td><td>{{ \App\Models\Evaluation::TYPES[$criterion->type] }}</td><td>{{ number_format($criterion->weight, 2) }} %</td><td>{{ $criterion->is_active ? 'Activo' : 'Inactivo' }}{{ $criterion->is_gradable ? '' : ' · Sin nota' }}</td><td>
                <a class="table-link" href="{{ route('criterios.index', ['offering' => $offering, 'editar' => $criterion->id]) }}">Editar</a>
                @if ($criterion->is_active)<form method="POST" action="{{ route('criterios.destroy', [$offering, $criterion]) }}">@csrf @method('DELETE')<button class="btn-link" data-confirm="{{ $criterion->grades_count ? 'Se desactivará el criterio y se conservarán sus notas. ¿Continuar?' : '¿Eliminar este criterio?' }}">{{ $criterion->grades_count ? 'Desactivar' : 'Eliminar' }}</button></form>@endif
            </td></tr>
        @empty <tr><td colspan="6">Aún no hay criterios registrados.</td></tr>@endforelse
        </tbody></table></div>
    </div></div>
@endsection
