@extends('layouts.app')

@section('title', 'Evaluaciones')

@section('content')
    @if (! $offering)
        <div class="page-head">
            <div>
                <h1 class="page-title">Evaluaciones</h1>
                <p class="page-lead">Registra las calificaciones de tus cursos.</p>
            </div>
        </div>

        <div class="empty">Aún no tienes cursos asignados en el período vigente.</div>
    @else
        <div class="page-head">
            <div>
                <h1 class="page-title">Evaluaciones</h1>
                <p class="page-lead">
                    {{ $offering->course->name }} · {{ $offering->period->name }} · Sección {{ mb_strtolower($offering->section) }}
                    · {{ $offering->enrolled_count }} estudiantes matriculados
                </p>
            </div>

            @if ($offerings->count() > 1)
                <form method="GET" action="{{ route('teacher.evaluations.index') }}" class="page-actions">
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
                <h2 class="card-title">Evaluaciones del curso</h2>

                <div class="tabs">
                    @foreach ($evaluations as $item)
                        <a href="{{ route('teacher.evaluations.index', ['curso' => $offering->id, 'evaluacion' => $item->id]) }}"
                           class="tab {{ $evaluation && $evaluation->id === $item->id ? 'is-active' : '' }}">
                            {{ $item->name }} · {{ $item->weight }} %
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        @if ($evaluation)
            <div class="card mt-18">
                <div class="card-body">
                    <h2 class="card-title">Registrar notas · {{ $evaluation->name }} ({{ $evaluation->weight }} %)</h2>

                    <form method="POST" action="{{ route('teacher.evaluations.update', $evaluation) }}">
                        @csrf
                        @method('PUT')

                        <div class="table-wrap">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Código</th>
                                        <th>Estudiante</th>
                                        <th class="num">Nota (0 - 20)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($enrollments as $enrollment)
                                        <tr>
                                            <td>{{ $enrollment->student->username }}</td>
                                            <td>{{ $enrollment->student->full_name }}</td>
                                            <td class="num">
                                                <input type="number"
                                                       name="scores[{{ $enrollment->id }}]"
                                                       class="input input-sm input-score mono-num"
                                                       min="0"
                                                       max="20"
                                                       step="0.01"
                                                       value="{{ old('scores.'.$enrollment->id, $grades->get($enrollment->id)?->score) }}"
                                                       aria-label="Nota de {{ $enrollment->student->full_name }}">
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">Guardar notas</button>
                            <span class="muted small">Escala vigesimal: 0 a 20.</span>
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
                                @foreach ($evaluations as $item)
                                    <th class="num">{{ $item->name }}</th>
                                @endforeach
                                <th class="num">Promedio</th>
                                <th class="num">Nota final</th>
                                <th>Condición</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($enrollments as $enrollment)
                                @php $row = $summary->get($enrollment->id); @endphp
                                <tr>
                                    <td>{{ $enrollment->student->username }}</td>
                                    <td>{{ $enrollment->student->full_name }}</td>
                                    @foreach ($evaluations as $item)
                                        @php $score = $row['scores']->get($item->id)?->score; @endphp
                                        <td class="num mono-num">{{ $score === null ? '—' : number_format($score, 2) }}</td>
                                    @endforeach
                                    <td class="num mono-num">
                                        {{ $row['average'] === null ? '—' : number_format($row['average'], 2) }}
                                    </td>
                                    <td class="num mono-num">{{ $row['final'] ?? '—' }}</td>
                                    <td>{{ $row['condition'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <p class="table-caption">
                    Promedio ponderado con los pesos de cada evaluación · Nota final = promedio redondeado ·
                    Se aprueba con nota final mayor o igual a {{ config('institution.grading.passing') }}.
                </p>
            </div>
        </div>
    @endif
@endsection
