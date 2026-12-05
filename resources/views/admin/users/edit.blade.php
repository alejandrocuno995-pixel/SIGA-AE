@extends('layouts.app')

@section('title', 'Editar usuario')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Editar usuario</h1>
            <p class="page-lead">Datos de acceso, perfil y estado de la cuenta.</p>
        </div>

        <div class="page-actions">
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Volver</a>
        </div>
    </div>

    @include('admin.users.partials.form', ['isEdit' => true])
@endsection
