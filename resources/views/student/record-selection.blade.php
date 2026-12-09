<form method="GET" class="card mb-16"><div class="card-body">
    <label class="field-label" for="record-period">Período académico</label>
    <select class="select" name="periodo" id="record-period" onchange="this.form.submit()">
        @foreach ($periods as $item)<option value="{{ $item->id }}" @selected($item->id === (int) $periodId)>{{ $item->name }}</option>@endforeach
    </select>
    @if (! ($periodOnly ?? false) && $enrollments->isNotEmpty())
    <label class="field-label" for="record-enrollment">Unidad didáctica</label>
    <select class="select" name="matricula" id="record-enrollment" onchange="this.form.submit()">
        @foreach ($enrollments as $item)<option value="{{ $item->id }}" @selected($item->id === $enrollment?->id)>{{ $item->offering->course->name }} · {{ $item->status }}</option>@endforeach
    </select>
    @endif
    <button class="btn btn-secondary mt-16">Consultar</button>
</div></form>
