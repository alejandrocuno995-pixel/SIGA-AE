<div class="table-wrap mt-20">
    <table class="table">
        <thead>
            <tr>
                <th>Reporte</th>
                <th>Curso / estudiante</th>
                <th>Período</th>
                <th>Sección</th>
                <th class="actions">Acción</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $row)
                <tr>
                    <td>{{ $row['report'] }}</td>
                    <td>{{ $row['target'] }}</td>
                    <td>{{ $row['period'] }}</td>
                    <td>{{ $row['section'] }}</td>
                    <td class="actions">
                        <a href="{{ $row['url'] }}" class="table-link">Ver</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center muted">
                        No hay reportes disponibles con los filtros seleccionados.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
