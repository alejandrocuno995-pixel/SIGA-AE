@extends('layouts.app')

@section('title', 'Asistencia')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/attendance-module.css') }}">
@endpush

@section('content')
    <div class="attendance-ui attendance-platform">
        @if (! $offering)
            <div class="page-head attendance-hero">
                <div>
                    <span class="attendance-hero-kicker">MÓDULO 3 · CONTROL Y GESTIÓN</span>
                    <h1 class="page-title">Asistencia</h1>
                    <p class="page-lead">Registra y consulta la asistencia de las sesiones de tus cursos.</p>
                </div>
            </div>

            @include('teacher.attendance.partials.module-navigation')

            <div class="empty attendance-empty">Aún no tienes cursos asignados en el período vigente.</div>
        @else
            @php
                $enrollmentsCount = $enrollments->count();
                $pending = \App\Models\AttendanceRecord::with(['session', 'enrollment.student'])
                    ->where('status', \App\Models\AttendanceRecord::ABSENT_UNJUSTIFIED)
                    ->whereHas('session', fn ($q) => $q->where('course_offering_id', $offering->id))
                    ->get()
                    ->sortBy(fn ($record) => $record->enrollment->student->academic_identifier);
                $dpiCount = collect($summary['rows'])
                    ->filter(fn ($row) => $row['attendance']['situation'] === \App\Services\AcademicService::DPI)
                    ->count();
            @endphp

            <div class="page-head attendance-hero">
                <div>
                    <span class="attendance-hero-kicker">MÓDULO 3 · CONTROL Y GESTIÓN</span>
                    <h1 class="page-title">Asistencia</h1>
                    <p class="page-lead">
                        {{ $offering->course->name }} · {{ $offering->period->name }} · Sección {{ mb_strtolower($offering->section) }}
                    </p>
                </div>

                <div class="attendance-hero-meta">
                    <span class="attendance-hero-chip">{{ $offering->period->name }} · {{ mb_strtolower($offering->turn) }}</span>
                    @if ($offerings->count() > 1)
                        <form method="GET" action="{{ route('teacher.attendance.index') }}" class="page-actions">
                            <select name="curso" class="select attendance-course-select" onchange="this.form.submit()" aria-label="Seleccionar curso">
                                @foreach ($offerings as $item)
                                    <option value="{{ $item->id }}" @selected($item->id === $offering->id)>{{ $item->course->name }}</option>
                                @endforeach
                            </select>
                        </form>
                    @endif
                </div>
            </div>

            @include('teacher.attendance.partials.module-navigation')

            <div class="attendance-overview">
                <article class="attendance-overview-card">
                    <span class="attendance-overview-icon">ES</span>
                    <div><strong>{{ $enrollmentsCount }}</strong><span>Estudiantes matriculados</span></div>
                </article>
                <article class="attendance-overview-card">
                    <span class="attendance-overview-icon attendance-overview-icon-blue">SE</span>
                    <div><strong>{{ $summary['sessionCount'] }}</strong><span>Sesiones registradas</span></div>
                </article>
                <article class="attendance-overview-card">
                    <span class="attendance-overview-icon attendance-overview-icon-amber">FI</span>
                    <div><strong>{{ $pending->count() }}</strong><span>Faltas por justificar</span></div>
                </article>
                <article class="attendance-overview-card">
                    <span class="attendance-overview-icon attendance-overview-icon-red">!</span>
                    <div><strong>{{ $dpiCount }}</strong><span>Estudiantes en riesgo DPI</span></div>
                </article>
            </div>

            <div class="card attendance-panel">
                <div class="card-body">
                    <div class="card-head-row attendance-section-head">
                        <div>
                            <span class="attendance-section-kicker">SEGUIMIENTO DEL CURSO</span>
                            <h2 class="card-title mb-0">Sesiones registradas</h2>
                            <p class="attendance-section-description">Selecciona una sesión para registrar o revisar la asistencia.</p>
                        </div>
                        <details class="pop">
                            <summary class="btn btn-primary btn-sm">+ Nueva sesión</summary>
                            <div class="pop-panel">
                                <form method="POST" action="{{ route('teacher.attendance.sessions.store') }}">
                                    @csrf
                                    <input type="hidden" name="course_offering_id" value="{{ $offering->id }}">

                                    <div class="field">
                                        <label class="field-label" for="session_number">Número de sesión</label><input id="session_number" name="number" type="number" min="1" max="65535" class="input" value="{{ ($sessions->max('number') ?? 0) + 1 }}" required>
                                        <label class="field-label" for="session_date">Fecha</label>
                                        <input id="session_date" name="date" type="date" class="input input-sm"
                                               value="{{ now()->toDateString() }}">
                                    </div>

                                    <div class="field">
                                        <label class="field-label" for="session_topic">Tema</label>
                                        <input id="session_topic" name="topic" type="text" class="input input-sm"
                                               placeholder="Tema de la sesión">
                                    </div>

                                    <button class="btn btn-primary btn-sm btn-block">Registrar sesión</button>
                                </form>
                            </div>
                        </details>
                    </div>

                    @if ($sessions->isNotEmpty())
                        <div class="tabs mt-16 attendance-session-list">
                            @foreach ($sessions as $item)
                                <a href="{{ route('teacher.attendance.index', ['curso' => $offering->id, 'sesion' => $item->id]) }}"
                                   class="tab attendance-session-tab {{ $session && $session->id === $item->id ? 'is-active' : '' }}">
                                    <span>Sesión {{ $item->number }}</span>
                                    <small>{{ $item->date->format('d/m/Y') }}</small>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <div class="attendance-session-empty">
                            <strong>Aún no hay sesiones registradas</strong>
                            <span>Usa “Nueva sesión” para crear la primera y empezar a tomar asistencia.</span>
                        </div>
                    @endif
                </div>
            </div>

            @if ($session)
                <div class="card mt-18 attendance-panel">
                    <div class="card-body">
                        <div class="card-head-row attendance-section-head">
                            <div>
                                <span class="attendance-section-kicker">PASE DE LISTA</span>
                                <h2 class="card-title mb-0">Sesión {{ $session->number }}</h2>
                                <p class="attendance-section-description">
                                    {{ $session->date->format('d/m/Y') }}
                                    @if ($session->topic)
                                        · {{ $session->topic }}
                                    @endif
                                </p>
                            </div>
                            <span class="attendance-session-count">{{ $enrollmentsCount }} estudiantes</span>
                        </div>

                        <form method="POST" action="{{ route('teacher.attendance.records.update', $session) }}">
                            @csrf
                            @method('PUT')

                            <div class="table-wrap mt-16">
                                <table class="table attendance-register-table">
                                    <thead>
                                        <tr>
                                            <th>Código</th>
                                            <th>Estudiante</th>
                                            @foreach ($statuses as $code => $label)
                                                <th class="num attendance-col-{{ strtolower($code) }}" title="{{ $label }}">{{ $code }}</th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($enrollments as $enrollment)
                                            @php $current = $records->get($enrollment->id)?->status ?? 'P'; @endphp
                                            <tr>
                                                <td class="attendance-student-code">{{ $enrollment->student->academic_identifier }}</td>
                                                <td class="attendance-student-name">{{ $enrollment->student->full_name }}</td>
                                                @foreach (array_keys($statuses) as $code)
                                                    <td class="num attendance-choice-cell">
                                                        <input class="attendance-radio attendance-radio-{{ strtolower($code) }}"
                                                               type="radio"
                                                               name="statuses[{{ $enrollment->id }}]"
                                                               value="{{ $code }}"
                                                               @checked($current === $code)
                                                               aria-label="{{ $statuses[$code] }} de {{ $enrollment->student->full_name }}">
                                                    </td>
                                                @endforeach
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <div class="form-actions attendance-form-footer"><button type="button" class="btn btn-secondary" onclick="this.form.querySelectorAll('input[type=radio][value=P]').forEach(input => input.checked = true)">Marcar todos presentes</button>
                                <span class="attendance-status-legend">
                                    <span><b class="is-p">P</b> Presente</span>
                                    <span><b class="is-t">T</b> Tardanza</span>
                                    <span><b class="is-fi">FI</b> Falta injustificada</span>
                                    <span><b class="is-fj">FJ</b> Falta justificada</span>
                                </span>
                                <button type="submit" class="btn btn-primary attendance-save-button">Guardar asistencia</button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif

            <div class="card mt-18 attendance-panel">
                <div class="card-body">
                    <div class="attendance-section-heading">
                        <div>
                            <span class="attendance-section-kicker">RESUMEN DEL PERÍODO</span>
                            <h2 class="card-title mb-0">Consolidado del curso</h2>
                        </div>
                        <span class="attendance-session-count">{{ $summary['sessionCount'] }} sesiones</span>
                    </div>

                    <div class="table-wrap">
                        <table class="table attendance-summary-table">
                            <thead>
                                <tr>
                                    <th>Código</th>
                                    <th>Estudiante</th>
                                    <th class="num attendance-col-p">P</th>
                                    <th class="num attendance-col-t">T</th>
                                    <th class="num attendance-col-fi">FI</th>
                                    <th class="num attendance-col-fj">FJ</th>
                                    <th class="num">% de FI</th>
                                    <th>Situación</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($summary['rows'] as $row)
                                    <tr>
                                        <td class="attendance-student-code">{{ $row['student']->academic_identifier }}</td>
                                        <td class="attendance-student-name">{{ $row['student']->full_name }}</td>
                                        <td class="num">{{ $row['attendance']['p'] }}</td>
                                        <td class="num">{{ $row['attendance']['t'] }}</td>
                                        <td class="num">{{ $row['attendance']['fi'] }}</td>
                                        <td class="num">{{ $row['attendance']['fj'] }}</td>
                                        <td class="num">{{ number_format($row['attendance']['fi_percent'], 2) }} %</td>
                                        <td>
                                            <span class="attendance-condition-badge {{ $row['attendance']['situation'] === \App\Services\AcademicService::DPI ? 'is-risk' : 'is-regular' }}">
                                                {{ $row['attendance']['situation'] }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td class="attendance-table-empty" colspan="8">Aún no hay estudiantes matriculados en este curso.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <p class="table-caption">
                        Se considera DPI cuando las faltas injustificadas superan el 30 % de las sesiones.
                    </p>
                </div>
            </div>

            @if ($pending->isNotEmpty())
                <div class="card mt-18 attendance-panel">
                    <div class="card-body">
                        <div class="attendance-section-heading">
                            <div>
                                <span class="attendance-section-kicker">REQUIERE ATENCIÓN</span>
                                <h2 class="card-title mb-0">Faltas injustificadas por justificar</h2>
                            </div>
                            <span class="attendance-pending-count">{{ $pending->count() }} pendientes</span>
                        </div>

                        <div class="table-wrap">
                            <table class="table table-compact attendance-summary-table">
                                <thead>
                                    <tr>
                                        <th>Estudiante</th>
                                        <th>Sesión</th>
                                        <th>Fecha</th>
                                        <th class="actions">Acción</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($pending as $record)
                                        <tr>
                                            <td class="attendance-student-name">{{ $record->enrollment->student->full_name }}</td>
                                            <td>Sesión {{ $record->session->number }}</td>
                                            <td>{{ $record->session->date->format('d/m/Y') }}</td>
                                            <td class="actions">
                                                @include('partials.justify-absence', ['justifyRoute' => 'teacher.attendance.justify'])
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif
        @endif
    </div>
@endsection
