<div class="row g-2 mb-3">
    <div class="col-md-3">
        <label class="form-label">Tipo</label>
        <select name="tipo" class="form-select" required>
            @foreach(\App\Models\CriterioEvaluacion::TIPOS as $k => $v)
                <option value="{{ $k }}" @selected(old('tipo', $criterio->tipo ?? '') === $k)>{{ $v }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label">Nombre</label>
        <input name="nombre" class="form-control" maxlength="150" required value="{{ old('nombre', $criterio->nombre ?? '') }}">
    </div>
    <div class="col-md-1">
        <label class="form-label">Indic.</label>
        <input type="number" name="numero_indicador" min="1" max="99" class="form-control" value="{{ old('numero_indicador', $criterio->numero_indicador ?? '') }}">
    </div>
    <div class="col-md-1">
        <label class="form-label">Nota N°</label>
        <input type="number" name="numero_nota" min="1" max="99" class="form-control" value="{{ old('numero_nota', $criterio->numero_nota ?? '') }}">
    </div>
    <div class="col-md-1">
        <label class="form-label">Peso %</label>
        <input type="number" name="porcentaje" min="0" max="100" step="0.01" class="form-control" required value="{{ old('porcentaje', $criterio->porcentaje ?? 0) }}">
    </div>
    <div class="col-md-1">
        <label class="form-label">Orden</label>
        <input type="number" name="orden" min="1" max="999" class="form-control" required value="{{ old('orden', $criterio->orden ?? 1) }}">
    </div>
    <div class="col-md-1 d-flex align-items-end">
        <div class="form-check">
            <input type="checkbox" class="form-check-input" name="es_calificable" value="1" id="cal" @checked(old('es_calificable', $criterio->es_calificable ?? true))>
            <label for="cal" class="form-check-label">Calificable</label>
        </div>
    </div>
</div>
@if($criterio)
<div class="form-check mb-3">
    <input type="hidden" name="estado" value="0">
    <input type="checkbox" class="form-check-input" name="estado" value="1" id="est" @checked(old('estado', $criterio->estado))>
    <label for="est" class="form-check-label">Activo</label>
</div>
@endif
