@extends('layouts.app')

@section('title', 'Asistencia')

@section('content')
    @if (! $offering)
        <div class="page-head">
            <div>
                <h1 class="page-title">Asistencia</h1>
                <p class="page-lead">Registra la asistencia de las sesiones de tus cursos.</p>
            </div>
        </div>

        <div class="empty">Aún no tienes cursos asignados en el período vigente.</div>
    @else
        @php
            $enrollmentsCount = $enrollments->count();
            $pending = \App\Models\AttendanceRecord::with(['session', 'enrollment.student'])
                ->where('status', \App\Models\AttendanceRecord::ABSENT_UNJUSTIFIED)
                ->whereHas('session', fn ($q) => $q->where('course_offering_id', $offering->id))
                ->get()
                ->sortBy(fn ($record) => $record->enrollment->student->username);
        @endphp

        <div class="page-head">
            <div>
                <h1 class="page-title">Asistencia</h1>
                <p class="page-lead">
                    {{ $offering->course->name }} · {{ $offering->period->name }} · Sección {{ mb_strtolower($offering->section) }}
                    · {{ $enrollmentsCount }} estudiantes matriculados
                </p>
            </div>

            @if ($offerings->count() > 1)
                <form method="GET" action="{{ route('teacher.attendance.index') }}" class="page-actions">
                    <select name="curso" class="select" onchange="this.form.submit()">
                        @foreach ($offerings as $item)
                            <option value="{{ $item->id }}" @selected($item->id === $offering->id)>{{ $item->course->name }}</option>
                        @endforeach
                    </select>
                </form>
            @endif
        </div>

        <div class="card">
            <div class="card-body">
                <div class="card-head-row">
                    <h2 class="card-title mb-0">Sesiones registradas</h2>

                    <details class="pop">
                        <summary class="btn btn-secondary btn-sm">+ Nueva sesión</summary>
                        <div class="pop-panel">
                            <form method="POST" action="{{ route('teacher.attendance.sessions.store') }}">
                                @csrf
                                <input type="hidden" name="course_offering_id" value="{{ $offering->id }}">

                                <div class="field">
                                    <label class="field-label" for="session_number">Número de sesión</label>
                                    <input id="session_number" name="number" type="number" min="1" max="65535" class="input input-sm" value="{{ ($sessions->max('number') ?? 0) + 1 }}" required>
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

                <div class="tabs mt-16">
                    @foreach ($sessions as $item)
                        <a href="{{ route('teacher.attendance.index', ['curso' => $offering->id, 'sesion' => $item->id]) }}"
                           class="tab {{ $session && $session->id === $item->id ? 'is-active' : '' }}">
                            Sesión {{ $item->number }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        @if ($session)
            <div class="card mt-18">
                <div class="card-body">
                    <div class="card-head-row">
                        <div>
                            <h2 class="card-title mb-0">Asistencia de la sesión {{ $session->number }}</h2>
                            <p class="muted small mt-8">
                                {{ $session->date->format('d/m/Y') }}
                                @if ($session->topic)
                                    · {{ $session->topic }}
                                @endif
                            </p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('teacher.attendance.records.update', $session) }}">
                        @csrf
                        @method('PUT')

                        <button type="button" class="btn btn-secondary btn-sm mt-16" onclick="this.form.querySelectorAll('input[type=radio][value=P]').forEach(input => input.checked = true)">Marcar todos presentes</button>
                        <div class="table-wrap mt-16">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Código</th>
                                        <th>Estudiante</th>
                                        @foreach ($statuses as $code => $label)
                                            <th class="num" title="{{ $label }}">{{ $code }}</th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($enrollments as $enrollment)
                                        @php $current = $records->get($enrollment->id)?->status ?? 'P'; @endphp
                                        <tr>
                                            <td>{{ $enrollment->student->username }}</td>
                                            <td>{{ $enrollment->student->full_name }}</td>
                                            @foreach (array_keys($statuses) as $code)
                                                <td class="num">
                                                    <input type="radio"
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

                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">Guardar asistencia</button>
                            <span class="muted small">P: presente · T: tardanza · FI: falta injustificada · FJ: falta justificada</span>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        <div class="card mt-18">
            <div class="card-body">
                <h2 class="card-title">Consolidado del curso</h2>

                <div class="table-wrap">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Código</th>
                                <th>Estudiante</th>
                                <th class="num">P</th>
                                <th class="num">T</th>
                                <th class="num">FI</th>
                                <th class="num">FJ</th>
                                <th class="num">% de FI</th>
                                <th>Situación</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($summary['rows'] as $row)
                                <tr>
                                    <td>{{ $row['student']->username }}</td>
                                    <td>{{ $row['student']->full_name }}</td>
                                    <td class="num">{{ $row['attendance']['p'] }}</td>
                                    <td class="num">{{ $row['attendance']['t'] }}</td>
                                    <td class="num">{{ $row['attendance']['fi'] }}</td>
                                    <td class="num">{{ $row['attendance']['fj'] }}</td>
                                    <td class="num">{{ number_format($row['attendance']['fi_percent'], 2) }} %</td>
                                    <td>{{ $row['attendance']['situation'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <p class="table-caption">
                    {{ $summary['sessionCount'] }} sesiones registradas ·
                    Se considera DPI cuando las faltas injustificadas superan el 30 % de las sesiones.
                </p>
            </div>
        </div>

        @if ($pending->isNotEmpty())
            <div class="card mt-18">
                <div class="card-body">
                    <h2 class="card-title">Faltas injustificadas por justificar</h2>

                    <div class="table-wrap">
                        <table class="table table-compact">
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
                                        <td>{{ $record->enrollment->student->full_name }}</td>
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
@endsection
