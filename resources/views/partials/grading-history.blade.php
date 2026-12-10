@if ($events->isNotEmpty())
<details class="mt-16"><summary>Historial de cambios del plazo</summary>
    <div class="table-wrap mt-16"><table class="table"><thead><tr>
        <th>Fecha y responsable</th><th>Acción</th><th>Fecha anterior</th><th>Nueva fecha</th><th>Motivo</th>
    </tr></thead><tbody>
        @foreach ($events as $event)
        <tr><td>{{ $event->created_at->format('d/m/Y H:i') }}<br>{{ $event->actor?->full_name ?? 'Cuenta no disponible' }}</td>
            <td>{{ $event->action }}<br>{{ $event->is_enabled ? 'Registro habilitado' : 'Registro deshabilitado' }}</td>
            <td>{{ $event->previous_ends_on?->format('d/m/Y') ?? 'Sin fecha límite' }}</td>
            <td>{{ $event->ends_on?->format('d/m/Y') ?? 'Sin fecha límite' }}</td><td>{{ $event->reason }}</td></tr>
        @endforeach
    </tbody></table></div>
</details>
@endif
