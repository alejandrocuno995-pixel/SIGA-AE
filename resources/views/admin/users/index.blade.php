@extends('layouts.app')

@section('title', 'Usuarios')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Usuarios</h1>
            <p class="page-lead">Administra las cuentas de acceso al sistema.</p>
        </div>

        <div class="page-actions">
            <a href="{{ route('admin.users.create') }}" class="btn btn-primary">+ Nuevo usuario</a>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.users.index') }}" class="filters-users mb-20">
        <div class="field">
            <label class="field-label" for="buscar">Buscar</label>
            <input
                id="buscar"
                name="buscar"
                type="search"
                class="input"
                value="{{ $search }}"
                placeholder="Usuario, código, nombre o correo"
            >
        </div>

        <div class="field">
            <label class="field-label" for="rol">Rol</label>
            <select id="rol" name="rol" class="select">
                <option value="">Todos</option>
                @foreach ($roles as $role)
                    <option value="{{ $role->slug }}" @selected($roleSlug === $role->slug)>{{ $role->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="field">
            <label class="field-label" for="estado">Estado</label>
            <select id="estado" name="estado" class="select">
                <option value="">Todos</option>
                <option value="activo" @selected($status === 'activo')>Activo</option>
                <option value="bloqueado" @selected($status === 'bloqueado')>Bloqueado</option>
            </select>
        </div>

        <div class="field filters-action">
            <button type="submit" class="btn btn-secondary">Buscar</button>
        </div>
    </form>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Usuario</th>
                    <th>Código</th>
                    <th>Nombre completo</th>
                    <th>Rol</th>
                    <th>Estado</th>
                    <th class="actions">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td>{{ $user->username }}</td>
                        <td>{{ $user->academic_code ?? 'Sin registrar' }}</td>
                        <td>{{ $user->full_name }}</td>
                        <td>{{ $user->role_name }}</td>
                        <td>{{ $user->isActive() ? 'Activo' : 'Bloqueado' }}</td>
                        <td class="actions">
                            <a href="{{ route('admin.users.edit', $user) }}" class="btn-link">Editar</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center muted">No se encontraron cuentas con los filtros seleccionados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <p class="table-caption">Mostrando {{ $users->count() }} {{ $users->count() === 1 ? 'cuenta' : 'cuentas' }}</p>

    {{ $users->links() }}
@endsection
