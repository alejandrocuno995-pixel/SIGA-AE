<nav class="tabs mt-16 attendance-module-tabs" aria-label="Navegación del módulo de asistencia">
    <a href="{{ route('teacher.attendance.index') }}" @class(['tab', 'is-active' => request()->routeIs('teacher.attendance.index')])>Sesiones</a>
    <a href="{{ route('teacher.attendance.session') }}" @class(['tab', 'is-active' => request()->routeIs('teacher.attendance.session')])>Pase de lista</a>
    <a href="{{ route('teacher.attendance.justification.form') }}" @class(['tab', 'is-active' => request()->routeIs('teacher.attendance.justification.form')])>Justificaciones</a>
    <a href="{{ route('teacher.attendance.individual') }}" @class(['tab', 'is-active' => request()->routeIs('teacher.attendance.individual')])>Consulta individual</a>
    <a href="{{ route('teacher.attendance.consolidated') }}" @class(['tab', 'is-active' => request()->routeIs('teacher.attendance.consolidated')])>Consolidado</a>
</nav>
