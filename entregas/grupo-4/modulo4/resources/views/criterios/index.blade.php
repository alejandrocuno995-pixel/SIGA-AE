@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Criterios de evaluación</h2>
    <p class="text-muted">
        {{ $carga->unidadDidactica->nombre ?? '' }} — Sección {{ $carga->seccion->nombre ?? '' }} / {{ $carga->turno->nombre ?? '' }}
    </p>

    @if(session('ok')) <div class="alert alert-success">{{ session('ok') }}</div> @endif
    @if($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif

    {{-- Barra de ponderación --}}
    <div class="mb-3">
        <strong>Ponderación asignada: {{ number_format($usado, 2) }} % / 100 %</strong>
        <div class="progress" style="height:18px">
            <div class="progress-bar {{ abs($usado - 100) < 0.01 ? 'bg-success' : ($usado > 100 ? 'bg-danger' : 'bg-warning') }}"
                 style="width: {{ min($usado, 100) }}%"></div>
        </div>
        @if(abs($usado - 100) >= 0.01)
            <small class="text-danger">La suma debe ser exactamente 100 % para calcular el promedio final.</small>
        @endif
    </div>

    <table class="table table-sm table-bordered align-middle">
        <thead class="table-light">
            <tr><th>#</th><th>Tipo</th><th>Nombre</th><th>Ind.</th><th>Nota N°</th><th>Peso %</th><th>Calificable</th><th>Estado</th><th></th></tr>
        </thead>
        <tbody>
        @forelse($criterios as $c)
            <tr class="{{ $c->estado ? '' : 'table-secondary' }}">
                <td>{{ $c->orden }}</td>
                <td>{{ \App\Models\CriterioEvaluacion::TIPOS[$c->tipo] }}</td>
                <td>{{ $c->nombre }}</td>
                <td>{{ $c->numero_indicador }}</td>
                <td>{{ $c->numero_nota }}</td>
                <td>{{ number_format($c->porcentaje, 2) }}</td>
                <td>{{ $c->es_calificable ? 'Sí' : 'No' }}</td>
                <td>{{ $c->estado ? 'Activo' : 'Inactivo' }}</td>
                <td class="text-nowrap">
                    <a class="btn btn-sm btn-outline-primary" href="{{ route('criterios.edit', [$carga->id_carga, $c->id_criterio]) }}">Editar</a>
                    <form class="d-inline" method="POST" action="{{ route('criterios.destroy', [$carga->id_carga, $c->id_criterio]) }}"
                          onsubmit="return confirm('¿Eliminar este criterio?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="9" class="text-center text-muted">Aún no hay criterios.</td></tr>
        @endforelse
        </tbody>
    </table>

    <h5 class="mt-4">Nuevo criterio</h5>
    <form method="POST" action="{{ route('criterios.store', $carga->id_carga) }}">
        @csrf
        @include('criterios._form', ['criterio' => null])
        <button class="btn btn-primary">Agregar</button>
        <a class="btn btn-outline-success" href="{{ route('calificaciones.index', $carga->id_carga) }}">Ir a matriz de calificaciones →</a>
    </form>
</div>
@endsection
