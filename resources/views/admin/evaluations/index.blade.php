@extends('layouts.app')

@section('title', 'Evaluaciones')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Evaluaciones</h1>
            <p class="page-lead">Avance del registro de calificaciones del período {{ $period?->name }}.</p>
        </div>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Unidad didáctica</th>
                    <th>Docente</th>
                    <th>Evaluaciones</th>
                    <th class="num">Notas registradas</th>
                    <th class="num">Avance</th>
                    <th class="actions">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($offerings as $offering)
                    <tr>
                        <td>{{ $offering->course->name }}</td>
                        <td>{{ $offering->teacher->full_name }}</td>
                        <td>
                            <div class="chips">
                                @foreach ($offering->evaluations as $evaluation)
                                    <span class="chip">{{ $evaluation->name }} · {{ $evaluation->weight }} %</span>
                                @endforeach
                            </div>
                        </td>
                        <td class="num">{{ $offering->grades_registered }} / {{ $offering->grades_expected }}</td>
                        <td class="num">{{ $offering->grades_progress }} %</td>
                        <td class="actions">
                            <a class="table-link" href="{{ route('criterios.index', $offering) }}">Criterios</a>
                            <a class="table-link" href="{{ route('calificaciones.index', $offering) }}">Calificaciones</a>
                            <a href="{{ route('reports.acta', $offering) }}" class="table-link">Ver acta</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center muted">No hay cursos registrados en el período vigente.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
