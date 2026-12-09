<div class="attendance-heading">
    <p class="attendance-institution">Instituto de Educación Superior Público Pedro P. Díaz</p>
    <p class="attendance-program">Programa de Desarrollo de Sistemas de Información</p>
    <div class="attendance-heading-row">
        <div>
            <p class="attendance-module">Módulo 3: Control y Gestión de Asistencia</p>
            <h1 class="page-title">{{ $pageTitle }}</h1>
            <p class="page-lead">{{ $pageDescription }}</p>
        </div>
        <span class="attendance-period">{{ $offering?->period->name ?? 'Sin período' }} <span aria-hidden="true">·</span> {{ $offering?->turn }}</span>
    </div>
    @include('teacher.attendance.partials.module-navigation')
</div>
