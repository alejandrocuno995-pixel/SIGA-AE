@extends('layouts.app')
@section('title', 'Mi boleta')
@section('content')
<div class="page-head"><h1 class="page-title">Mi boleta</h1>
    @if ($rows->isNotEmpty())<a class="btn btn-primary" href="{{ route('student.report-card.pdf', ['periodo' => $periodId]) }}">Descargar PDF</a>@endif
</div>
@include('student.record-selection', ['periodOnly' => true])
@if ($rows->isEmpty())<div class="empty">No hay matrículas en el período seleccionado.</div>
@else <div class="doc-shell"><div class="doc"><p>{{ config('institution.name') }}</p>@include('partials.period-report-card')</div></div> @endif
@endsection
