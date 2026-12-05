@extends('layouts.app')

@section('title', 'Centro de reportes')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Centro de reportes</h1>
            <p class="page-lead">Selecciona el tipo de reporte y los datos que deseas consultar.</p>
        </div>
    </div>

    @include('reports.partials.filters', [
        'action' => route('teacher.reports.index'),
        'teacher' => $teacher,
    ])

    @include('reports.partials.results', ['rows' => $rows])
@endsection
