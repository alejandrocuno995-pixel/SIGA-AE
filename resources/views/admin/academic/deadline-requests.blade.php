<section id="solicitudes-plazo" class="card mt-18"><div class="card-body">
    <h2 class="card-title">Solicitudes de ampliación de notas</h2>
    <p class="muted">El docente puede ampliar un día por plazo autorizado. Las solicitudes para más días requieren una decisión administrativa. Aprobar una solicitud habilita el registro hasta la fecha solicitada y establece un nuevo plazo autorizado.</p>
    @forelse ($deadlineRequests as $item)
    <details class="mt-16" @if ($item->status === 'pendiente') open @endif>
        <summary>{{ $item->offering->course->name }} — {{ $item->teacher->full_name }} — {{ ucfirst($item->status) }}</summary>
        <p>Fecha al solicitar: {{ $item->base_ends_on->format('d/m/Y') }}. Fecha solicitada: <strong>{{ $item->requested_ends_on->format('d/m/Y') }}</strong>.</p>
        <p>Motivo: {{ $item->reason }}</p>
        @if ($item->status === 'pendiente')
            <form method="POST" action="{{ route('admin.grading.requests.update', $item) }}">@csrf @method('PUT')
                <label class="field-label" for="decision-reason-{{ $item->id }}">Respuesta y motivo de la decisión</label>
                <textarea id="decision-reason-{{ $item->id }}" name="admin_comment" class="input" minlength="5" maxlength="500" required></textarea>
                <div class="form-actions"><button class="btn btn-primary" name="decision" value="aprobar">Aprobar y habilitar plazo</button>
                <button class="btn btn-secondary" name="decision" value="rechazar">Rechazar solicitud</button></div>
            </form>
        @else
            <p>Respuesta: {{ $item->admin_comment }}. Responsable: {{ $item->reviewer?->full_name ?? 'Cuenta no disponible' }}.</p>
        @endif
    </details>
    @empty
        <p>No hay solicitudes de ampliación.</p>
    @endforelse
</div></section>
<section class="card mt-18"><div class="card-body"><h2 class="card-title">Cambios recientes de plazos</h2>
    <p class="muted">Se muestran los últimos 50 cambios de todos los cursos. El responsable, las fechas y el motivo quedan registrados.</p>
    @include('partials.grading-history', ['events' => $deadlineEvents])
</div></section>
