@extends('layouts.app')

@section('title', 'Roles y permisos')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Roles y permisos</h1>
            <p class="page-lead">Define las acciones disponibles para cada perfil.</p>
        </div>
    </div>

    <div class="roles-layout">
        <div class="card">
            <div class="card-body">
                <h2 class="card-title">Roles</h2>

                <div class="role-list">
                    @foreach ($roles as $role)
                        <a href="{{ route('admin.roles.index', ['rol' => $role->id]) }}"
                           class="role-item {{ $selected?->id === $role->id ? 'is-active' : '' }}">
                            {{ $role->name }}
                        </a>
                    @endforeach
                </div>

                <details class="new-role">
                    <summary class="btn btn-secondary btn-block mt-16">+ Nuevo rol</summary>

                    <form method="POST" action="{{ route('admin.roles.store') }}" class="new-role-form">
                        @csrf

                        <div class="field">
                            <label class="field-label" for="role_name">Nombre del rol</label>
                            <input id="role_name" name="name" type="text" class="input" placeholder="Secretaría académica">
                        </div>

                        <div class="field">
                            <label class="field-label" for="role_description">Descripción</label>
                            <input id="role_description" name="description" type="text" class="input" placeholder="Opcional">
                        </div>

                        <button type="submit" class="btn btn-primary btn-block btn-sm">Crear rol</button>
                    </form>
                </details>
            </div>
        </div>

        @if ($selected)
            <div class="card">
                <div class="card-body">
                    <h2 class="card-title">Permisos del rol {{ $selected->name }}</h2>

                    <form method="POST" action="{{ route('admin.roles.permissions', $selected) }}">
                        @csrf
                        @method('PUT')

                        <div class="field">
                            <label class="field-label" for="role_display">Nombre del rol</label>
                            <input id="role_display" type="text" class="input" value="{{ $selected->name }}" disabled>
                        </div>

                        <div class="checkbox-grid mt-20">
                            @foreach ($permissions as $permission)
                                <label class="checkbox-row">
                                    <input type="checkbox"
                                           name="permissions[]"
                                           value="{{ $permission->id }}"
                                           @checked($selected->hasPermission($permission->slug))>
                                    <span>{{ $permission->name }}</span>
                                </label>
                            @endforeach
                        </div>

                        <button type="submit" class="btn btn-primary mt-24">Guardar permisos</button>
                    </form>
                </div>
            </div>
        @endif
    </div>
@endsection
