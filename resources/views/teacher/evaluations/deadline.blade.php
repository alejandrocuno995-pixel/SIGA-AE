<section class="card mb-20" id="plazo-notas"><div class="card-body">
    <h2 class="card-title">Plazo de registro de notas</h2>
    <p>Estado: <strong>{{ $offering->gradesAreOpen() ? 'Abierto' : 'Cerrado' }}</strong>.
        Desde {{ $offering->grading_starts_on?->format('d/m/Y') ?? 'sin fecha inicial' }}
        hasta {{ $offering->grading_ends_on?->format('d/m/Y') ?? 'sin fecha límite' }}.</p>
    <p class="muted">Las fechas incluyen el día de cierre, según la hora de Perú. Puedes ampliar un día en total respecto al último plazo autorizado por el administrador. Para más días, envía una solicitud.</p>
    @if ($offering->grading_teacher_extended_at)
        <p>El día adicional ya se utilizó. Fecha autorizada por administración: {{ $offering->grading_admin_ends_on?->format('d/m/Y') }}.</p>
    @endif
    @if ($offering->canTeacherExtend())
        <details class="mt-16"><summary class="btn btn-secondary">Ampliar un día</summary>
            <form class="mt-16" method="POST" action="{{ route('teacher.grading.extend', $offering) }}">@csrf
                <p>La nueva fecha será {{ $offering->grading_admin_ends_on->copy()->addDay()->format('d/m/Y') }}. Esta ampliación se utiliza una sola vez por plazo autorizado.</p>
                <label class="field-label" for="one-day-reason">Motivo de la ampliación</label>
                <textarea id="one-day-reason" name="reason" class="input" minlength="5" maxlength="500" required></textarea>
                <button class="btn btn-primary mt-16">Confirmar ampliación de un día</button>
            </form>
        </details>
    @endif
    @if ($offering->grading_ends_on && $offering->grading_admin_ends_on)
        @if ($deadlineRequests->where('status', 'pendiente')->isNotEmpty())
            <p class="mt-16">Tienes una solicitud pendiente de respuesta. La solicitud no modifica el plazo vigente.</p>
        @else
            <details class="mt-16"><summary class="btn btn-secondary">Solicitar más días al administrador</summary>
                <form class="mt-16" method="POST" action="{{ route('teacher.grading.requests.store', $offering) }}">@csrf
                    <label class="field-label" for="requested-end">Fecha límite solicitada</label>
                    <input id="requested-end" class="input" type="date" name="requested_ends_on"
                           min="{{ max(today()->toDateString(), $offering->grading_admin_ends_on->copy()->addDays(2)->toDateString(), $offering->grading_ends_on->copy()->addDay()->toDateString()) }}" required>
                    <label class="field-label mt-16" for="request-reason">Motivo</label>
                    <textarea id="request-reason" name="reason" class="input" minlength="5" maxlength="500" required></textarea>
                    <button class="btn btn-primary mt-16">Enviar solicitud</button>
                </form>
            </details>
        @endif
    @else
        <p>El administrador debe definir una fecha límite antes de gestionar ampliaciones.</p>
    @endif
    @if ($deadlineRequests->isNotEmpty())
        <details class="mt-16"><summary>Mis solicitudes de ampliación</summary>
            <div class="table-wrap mt-16"><table class="table"><thead><tr><th>Solicitada</th><th>Motivo</th><th>Estado</th><th>Respuesta administrativa</th></tr></thead><tbody>
            @foreach ($deadlineRequests as $item)
                <tr><td>{{ $item->requested_ends_on->format('d/m/Y') }}</td><td>{{ $item->reason }}</td><td>{{ ucfirst($item->status) }}</td><td>{{ $item->admin_comment ?? 'Pendiente de revisión' }}</td></tr>
            @endforeach
            </tbody></table></div>
        </details>
    @endif
    @include('partials.grading-history', ['events' => $deadlineEvents])
</div></section>
