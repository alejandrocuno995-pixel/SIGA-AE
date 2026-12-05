@extends('layouts.app')

@section('title', 'Mis cursos')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Mis cursos</h1>
            <p class="page-lead">
                Cursos asignados a {{ $teacher->full_name }} durante el período {{ $period?->name ?? 'vigente' }}.
            </p>
        </div>
    </div>

    @forelse ($offerings as $offering)
        <div class="course-card {{ $loop->first ? '' : 'mt-16' }}">
            <h2 class="course-card-title">{{ $offering->course->name }}</h2>

            <div class="chips mt-12">
                <span class="chip">{{ $offering->semester }} semestre</span>
                <span class="chip">Sección {{ mb_strtolower($offering->section) }}</span>
                <span class="chip">Turno {{ mb_strtolower($offering->turn) }}</span>
            </div>

            <div class="course-meta mt-12">
                Programa: {{ $offering->course->program->name }}<br>
                Estudiantes matriculados: {{ $offering->enrolled_count }}
            </div>

            <div class="course-actions">
                <a href="{{ route('teacher.attendance.index', ['curso' => $offering->id]) }}" class="btn btn-secondary">
                    Registrar asistencia
                </a>
                <a href="{{ route('teacher.evaluations.index', ['curso' => $offering->id]) }}" class="btn btn-secondary">
                    Registrar notas
                </a>
                <a href="{{ route('teacher.reports.index') }}" class="btn btn-primary">
                    Ver reportes
                </a>
            </div>
        </div>
    @empty
        <div class="empty">
            Aún no tienes cursos asignados en el período vigente.
        </div>
    @endforelse

    <div class="card mt-20">
        <div class="card-body">
            <h2 class="card-title">Recordatorio</h2>
            <p class="muted small">Las consultas y reportes corresponden a los cursos que tienes asignados.</p>
        </div>
    </div>
@endsection
