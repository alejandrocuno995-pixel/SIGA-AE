@extends('layouts.app')
@section('title', 'Matriz de calificaciones')
@section('content')
    @php $total = $criteria->where('type', '!=', 'RECUPERACION')->sum('weight'); @endphp
    <div class="page-head">
        <div><h1 class="page-title">Matriz de calificaciones</h1><p class="page-lead">{{ $offering->label }}</p></div>
        <a class="btn btn-secondary" href="{{ route('criterios.index', $offering) }}">Configurar criterios</a>
    </div>
    @if (abs($total - 100) > 0.001)<div class="notice">Las ponderaciones suman {{ number_format($total, 2) }} %. Completa el 100 % para obtener la nota final.</div>@endif
    @include('partials.grading-window')
    <p class="muted small">Notas de 0 a 20, con hasta dos decimales. El promedio se actualiza mientras escribes. Usa Enter o las flechas arriba y abajo para avanzar entre estudiantes.</p>
    <div id="matrix-status" role="status" aria-live="polite"></div>
    @if ($criteria->isEmpty() || $rows->isEmpty())
        <div class="empty">Se necesitan criterios calificables y estudiantes matriculados para registrar notas.</div>
    @else
    <form id="grade-matrix" method="POST" action="{{ route('calificaciones.store', $offering) }}" data-closed="{{ $offering->gradesAreOpen() ? 0 : 1 }}" data-passing="{{ $academic->passingGrade() }}" data-total="{{ $total }}">
        @csrf
        <div class="table-wrap"><table class="table"><thead><tr><th>Código</th><th>Estudiante</th>
            @foreach ($criteria as $criterion)<th class="num">{{ $criterion->name }}<br><span class="muted small">{{ $criterion->type === 'RECUPERACION' ? 'Recuperación' : $criterion->weight.' %' }}</span></th>@endforeach
            <th class="num">Promedio</th><th class="num">Nota final</th><th>Condición</th>
        </tr></thead><tbody>
        @foreach ($rows as $row)
            <tr data-dpi="{{ $row['condition'] === 'DPI' ? 1 : 0 }}">
                <td>{{ $row['student']->academic_identifier }}</td><td>{{ $row['student']->full_name }}</td>
                @foreach ($criteria as $criterion)
                    <td class="num"><input class="input input-sm input-score matrix-score" type="number" inputmode="decimal" min="0" max="20" step="0.01"
                        @readonly(! $offering->gradesAreOpen()) name="notas[{{ $row['enrollment']->id }}][{{ $criterion->id }}]"
                        value="{{ old('notas.'.$row['enrollment']->id.'.'.$criterion->id, $row['scores']->get($criterion->id)?->score) }}"
                        data-weight="{{ $criterion->weight }}" data-recovery="{{ $criterion->type === 'RECUPERACION' ? 1 : 0 }}"
                        aria-label="{{ $criterion->name }} de {{ $row['student']->full_name }}"></td>
                @endforeach
                <td class="num matrix-average">{{ $row['average'] === null ? '—' : number_format($row['average'], 2) }}</td>
                <td class="num matrix-final">{{ $row['final'] ?? '—' }}</td><td class="matrix-condition">{{ $row['condition'] }}</td>
            </tr>
        @endforeach
        </tbody></table></div>
        <div class="form-actions"><button class="btn btn-primary" id="save-matrix" @disabled(! $offering->gradesAreOpen())>Guardar calificaciones</button><span class="muted small">La recuperación solo mejora la nota final. Aprobar requiere {{ $academic->passingGrade() }} o más y no superar el límite de inasistencias.</span></div>
    </form>
    <script src="{{ asset('js/grade-matrix.js') }}" defer></script>
    @endif
@endsection
