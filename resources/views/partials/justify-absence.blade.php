<form method="POST" action="{{ route($justifyRoute, $record) }}">
    @csrf @method('PUT')
    <label class="field-label" for="reason-{{ $record->id }}">Motivo</label>
    <input class="input input-sm" id="reason-{{ $record->id }}" name="justification" maxlength="255" required>
    <label class="field-label" for="document-{{ $record->id }}">Número de documento</label>
    <input class="input input-sm" id="document-{{ $record->id }}" name="justification_document_number" maxlength="80" required>
    <button class="btn btn-secondary btn-sm mt-8">Justificar</button>
</form>
