@extends('layouts.app')
@section('title', 'Información académica')
@section('content')
<h1 class="page-title">Información académica</h1>
@include('student.record-selection', ['periodOnly' => true])
<div class="empty">No tienes matrículas registradas en el período seleccionado. Si cuentas con registros anteriores, selecciona otro período.</div>
@endsection
