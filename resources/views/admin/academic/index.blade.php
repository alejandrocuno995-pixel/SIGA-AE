@extends('layouts.app')

@section('title', 'Configuración académica')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Configuración académica</h1>
            <p class="page-lead">Organiza los períodos, las unidades didácticas y las matrículas.</p>
        </div>
    </div>

    <div class="stack">
        {{-- Períodos académicos -------------------------------------------- --}}
        <div class="card">
            <div class="card-body">
                <div class="card-head-row">
                    <h2 class="card-title mb-0">Períodos académicos</h2>

                    <details class="pop">
                        <summary class="btn btn-secondary btn-sm">+ Nuevo período</summary>
                        <div class="pop-panel">
                            <form method="POST" action="{{ route('admin.academic.periods.store') }}">
                                @csrf
                                <div class="field">
                                    <label class="field-label" for="period_name">Nombre</label>
                                    <input id="period_name" name="name" class="input input-sm" placeholder="2027-I">
                                </div>
                                <div class="field">
                                    <label class="field-label" for="period_start">Inicio</label>
                                    <input id="period_start" name="starts_on" type="date" class="input input-sm">
                                </div>
                                <div class="field">
                                    <label class="field-label" for="period_end">Fin</label>
                                    <input id="period_end" name="ends_on" type="date" class="input input-sm">
                                </div>
                                <button class="btn btn-primary btn-sm btn-block">Registrar</button>
                            </form>
                        </div>
                    </details>
                </div>

                <div class="table-wrap mt-16">
                    <table class="table table-compact">
                        <thead>
                            <tr>
                                <th>Período</th>
                                <th>Inicio</th>
                                <th>Fin</th>
                                <th>Cursos</th>
                                <th class="actions">Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($periods as $period)
                                <tr>
                                    <td>{{ $period->name }}</td>
                                    <td>{{ $period->starts_on->format('d/m/Y') }}</td>
                                    <td>{{ $period->ends_on->format('d/m/Y') }}</td>
                                    <td>{{ $period->offerings_count }}</td>
                                    <td class="actions">
                                        @if ($period->is_current)
                                            <span class="badge">Vigente</span>
                                        @else
                                            <form method="POST" action="{{ route('admin.academic.periods.current', $period) }}">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="btn-link">Marcar vigente</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Programas y cursos --------------------------------------------- --}}
        <div class="grid-2">
            <div class="card">
                <div class="card-body">
                    <h2 class="card-title">Unidades didácticas</h2>

                    <div class="table-wrap">
                        <table class="table table-compact">
                            <thead>
                                <tr>
                                    <th>Código</th>
                                    <th>Unidad didáctica</th>
                                    <th>Programa</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($courses as $course)
                                    <tr>
                                        <td>{{ $course->code }}</td>
                                        <td>{{ $course->name }}</td>
                                        <td class="muted">{{ $course->program->code }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="muted text-center">Sin unidades registradas.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <form method="POST" action="{{ route('admin.academic.courses.store') }}" class="mt-16">
                        @csrf
                        <h3 class="card-title-sm">Registrar unidad didáctica</h3>

                        <div class="field">
                            <label class="field-label" for="course_program">Programa de estudios</label>
                            <select id="course_program" name="program_id" class="select input-sm">
                                @foreach ($programs as $program)
                                    <option value="{{ $program->id }}">{{ $program->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="field">
                            <label class="field-label" for="course_name">Nombre</label>
                            <input id="course_name" name="name" class="input input-sm" placeholder="Redes de computadoras">
                        </div>

                        <div class="field">
                            <label class="field-label" for="course_code">Código</label>
                            <input id="course_code" name="code" class="input input-sm" placeholder="RC-501">
                        </div>

                        <button class="btn btn-primary btn-sm">Registrar</button>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <h2 class="card-title">Aperturar curso en un período</h2>

                    <form method="POST" action="{{ route('admin.academic.offerings.store') }}">
                        @csrf

                        <div class="field">
                            <label class="field-label" for="offering_course">Unidad didáctica</label>
                            <select id="offering_course" name="course_id" class="select input-sm">
                                @foreach ($courses as $course)
                                    <option value="{{ $course->id }}">{{ $course->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="field">
                            <label class="field-label" for="offering_period">Período</label>
                            <select id="offering_period" name="period_id" class="select input-sm">
                                @foreach ($periods as $period)
                                    <option value="{{ $period->id }}" @selected($period->is_current)>{{ $period->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="field">
                            <label class="field-label" for="offering_teacher">Docente</label>
                            <select id="offering_teacher" name="teacher_id" class="select input-sm">
                                @foreach ($teachers as $teacher)
                                    <option value="{{ $teacher->id }}">{{ $teacher->full_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-grid">
                            <div class="field">
                                <label class="field-label" for="offering_semester">Semestre</label>
                                <input id="offering_semester" name="semester" class="input input-sm" value="IV">
                            </div>
                            <div class="field">
                                <label class="field-label" for="offering_section">Sección</label>
                                <input id="offering_section" name="section" class="input input-sm" value="Única">
                            </div>
                        </div>

                        <div class="field">
                            <label class="field-label" for="offering_turn">Turno</label>
                            <select id="offering_turn" name="turn" class="select input-sm">
                                <option value="Mañana">Mañana</option>
                                <option value="Tarde">Tarde</option>
                                <option value="Noche" selected>Noche</option>
                            </select>
                        </div>

                        <p class="hint">Se crean automáticamente las evaluaciones 30 % / 40 % / 30 %.</p>

                        <button class="btn btn-primary btn-sm">Aperturar curso</button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Cursos abiertos ------------------------------------------------- --}}
        <div class="card">
            <div class="card-body">
                <h2 class="card-title">Cursos abiertos</h2>

                <div class="table-wrap">
                    <table class="table table-compact">
                        <thead>
                            <tr>
                                <th>Unidad didáctica</th>
                                <th>Período</th>
                                <th>Docente</th>
                                <th>Semestre</th>
                                <th>Sección</th>
                                <th>Turno</th>
                                <th class="num">Matriculados</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($offerings as $offering)
                                <tr>
                                    <td>{{ $offering->course->name }}</td>
                                    <td>{{ $offering->period->name }}</td>
                                    <td>{{ $offering->teacher->full_name }}</td>
                                    <td>{{ $offering->semester }}</td>
                                    <td>{{ $offering->section }}</td>
                                    <td>{{ $offering->turn }}</td>
                                    <td class="num">{{ $offering->enrolled_count }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="muted text-center">Aún no hay cursos aperturados.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Matrículas ------------------------------------------------------ --}}
        <div class="card">
            <div class="card-body">
                <h2 class="card-title">Matrículas</h2>

                <form method="POST" action="{{ route('admin.academic.enrollments.store') }}" class="filters-inline mb-16">
                    @csrf

                    <div class="field">
                        <label class="field-label" for="enroll_offering">Curso</label>
                        <select id="enroll_offering" name="course_offering_id" class="select input-sm">
                            @foreach ($offerings as $offering)
                                <option value="{{ $offering->id }}">{{ $offering->label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field">
                        <label class="field-label" for="enroll_student">Estudiante</label>
                        <select id="enroll_student" name="student_id" class="select input-sm">
                            @foreach ($students as $student)
                                <option value="{{ $student->id }}">{{ $student->username }} · {{ $student->full_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <button class="btn btn-secondary btn-sm">Matricular</button>
                </form>

                <div class="table-wrap">
                    <table class="table table-compact">
                        <thead>
                            <tr>
                                <th>Código</th>
                                <th>Estudiante</th>
                                <th>Curso</th>
                                <th>Estado</th>
                                <th class="actions">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($enrollments as $enrollment)
                                <tr>
                                    <td>{{ $enrollment->student->username }}</td>
                                    <td>{{ $enrollment->student->full_name }}</td>
                                    <td>{{ $enrollment->offering->course->name }}</td>
                                    <td>{{ ucfirst($enrollment->status) }}</td>
                                    <td class="actions">
                                        <form method="POST" action="{{ route('admin.academic.enrollments.destroy', $enrollment) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="btn-link"
                                                    data-confirm="¿Retirar la matrícula de {{ $enrollment->student->full_name }}?">
                                                Retirar
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="muted text-center">Sin matrículas registradas.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
