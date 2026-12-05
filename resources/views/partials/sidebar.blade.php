@php
    $user = auth()->user();

    $nav = match ($user->role_name) {
        'Administrador' => [
            ['label' => 'Inicio', 'route' => 'admin.dashboard', 'active' => request()->routeIs('admin.dashboard')],
            ['label' => 'Usuarios', 'route' => 'admin.users.index', 'active' => request()->routeIs('admin.users.*')],
            ['label' => 'Roles y permisos', 'route' => 'admin.roles.index', 'active' => request()->routeIs('admin.roles.*')],
            ['label' => 'Configuración académica', 'route' => 'admin.academic.index', 'active' => request()->routeIs('admin.academic.*')],
            ['label' => 'Asistencia', 'route' => 'admin.attendance.index', 'active' => request()->routeIs('admin.attendance.*')],
            ['label' => 'Evaluaciones', 'route' => 'admin.evaluations.index', 'active' => request()->routeIs('admin.evaluations.*')],
            ['label' => 'Reportes', 'route' => 'admin.reports.index', 'active' => request()->routeIs('admin.reports.*')],
        ],
        'Docente' => [
            ['label' => 'Inicio', 'route' => 'teacher.dashboard', 'active' => request()->routeIs('teacher.dashboard')],
            ['label' => 'Mis cursos', 'route' => 'teacher.courses.index', 'active' => request()->routeIs('teacher.courses.*')],
            ['label' => 'Asistencia', 'route' => 'teacher.attendance.index', 'active' => request()->routeIs('teacher.attendance.*')],
            ['label' => 'Evaluaciones', 'route' => 'teacher.evaluations.index', 'active' => request()->routeIs('teacher.evaluations.*')],
            ['label' => 'Reportes', 'route' => 'teacher.reports.index', 'active' => request()->routeIs('teacher.reports.*')],
        ],
        default => [
            ['label' => 'Inicio', 'route' => 'student.dashboard', 'active' => request()->routeIs('student.dashboard')],
            ['label' => 'Mi asistencia', 'route' => 'student.attendance.index', 'active' => request()->routeIs('student.attendance.*')],
            ['label' => 'Mis notas', 'route' => 'student.grades.index', 'active' => request()->routeIs('student.grades.*')],
            ['label' => 'Mi boleta', 'route' => 'student.report-card', 'active' => request()->routeIs('student.report-card')],
        ],
    };
@endphp

<aside class="sidebar">
    <div class="sidebar-brand">
        <div class="brand-name">{{ config('institution.system.name') }}</div>
        <div class="brand-sub">Gestión académica</div>
    </div>

    <nav class="sidebar-nav">
        @foreach ($nav as $item)
            <a href="{{ route($item['route']) }}"
               class="nav-item {{ $item['active'] ? 'is-active' : '' }}">
                {{ $item['label'] }}
            </a>
        @endforeach
    </nav>

    <div class="sidebar-foot">
        <a href="{{ route('profile.edit') }}"
           class="nav-item {{ request()->routeIs('profile.*') ? 'is-active' : '' }}">
            Mi perfil
        </a>

        <form method="POST" action="{{ route('logout') }}" class="logout-form">
            @csrf
            <button type="submit" class="logout-button">Cerrar sesión</button>
        </form>
    </div>
</aside>
