<nav class="tabs mt-16 attendance-module-tabs" aria-label="Navegación del módulo de asistencia">
    <a href="{{ route('teacher.attendance.index', request()->only('curso', 'sesion')) }}" @class(['tab', 'is-active' => request()->routeIs('teacher.attendance.index')])>Sesiones</a>
    <a href="{{ route('teacher.attendance.session', request()->only('curso', 'sesion')) }}" @class(['tab', 'is-active' => request()->routeIs('teacher.attendance.session')])>Pase de lista</a>
    <a href="{{ route('teacher.attendance.justification.form', request()->only('curso', 'sesion')) }}" @class(['tab', 'is-active' => request()->routeIs('teacher.attendance.justification.form')])>Justificaciones</a>
    <a href="{{ route('teacher.attendance.individual', request()->only('curso', 'sesion')) }}" @class(['tab', 'is-active' => request()->routeIs('teacher.attendance.individual')])>Consulta individual</a>
    <a href="{{ route('teacher.attendance.consolidated', request()->only('curso', 'sesion')) }}" @class(['tab', 'is-active' => request()->routeIs('teacher.attendance.consolidated')])>Consolidado</a>
</nav>
