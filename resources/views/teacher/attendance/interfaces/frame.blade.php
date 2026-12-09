@extends('layouts.app')
@push('styles')<link rel="stylesheet" href="{{ asset('css/attendance-module.css') }}">@endpush
@push('scripts')<script src="{{ asset('js/attendance-module.js') }}" defer></script>@endpush
@section('content')
<div class="attendance-ui">
    @include('teacher.attendance.interfaces.partials.heading', ['pageTitle' => $interfaceTitle, 'pageDescription' => 'Control y consulta de la asistencia registrada en el sistema.'])
    <form method="GET" class="attendance-card attendance-filter-bar">
        <label class="attendance-field"><span>Curso, período y sección</span><select name="curso" onchange="this.form.submit()">
            @foreach ($offerings as $item)<option value="{{ $item->id }}" @selected($item->id === $offering?->id)>{{ $item->label }}</option>@endforeach
        </select></label><button class="attendance-button attendance-button-light">Consultar curso</button>
    </form>
    @if (! $offering)<div class="empty">No tienes cursos asignados.</div>@else @yield('attendance-content') @endif
</div>
@endsection
