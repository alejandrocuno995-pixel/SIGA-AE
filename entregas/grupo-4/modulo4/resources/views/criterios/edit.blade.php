@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Editar criterio</h2>
    @if($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif
    <form method="POST" action="{{ route('criterios.update', [$carga->id_carga, $criterio->id_criterio]) }}">
        @csrf @method('PUT')
        @include('criterios._form')
        <button class="btn btn-primary">Guardar cambios</button>
        <a class="btn btn-secondary" href="{{ route('criterios.index', $carga->id_carga) }}">Cancelar</a>
    </form>
</div>
@endsection
