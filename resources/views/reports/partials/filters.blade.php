@php
    $isTeacher = $teacher !== null;

    $currentPeriod = \App\Models\Period::current();
@endphp

<form method="GET" action="{{ $action }}">
    <div class="card">
        <div class="card-body">
            <h2 class="card-title">Filtros del reporte</h2>

            <div class="filters filters-6">
                <div class="field span-2">
                    <label class="field-label" for="tipo">Tipo de reporte</label>
                    <select id="tipo" name="tipo" class="select">
                        @foreach ($options['types'] as $value => $label)
                            <option value="{{ $value }}" @selected($filters['tipo'] === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="field span-2">
                    <label class="field-label" for="periodo">Período</label>
                    <select id="periodo" name="periodo" class="select">
                        <option value="">Todos los períodos</option>
                        @foreach ($options['periods'] as $period)
                            <option value="{{ $period->id }}" @selected((string) $filters['periodo'] === (string) $period->id)>
                                {{ $period->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="field span-2">
                    <label class="field-label" for="seccion">Sección</label>
                    <select id="seccion" name="seccion" class="select">
                        <option value="">Todas</option>
                        @foreach ($options['sections'] as $section)
                            <option value="{{ $section }}" @selected($filters['seccion'] === $section)>{{ $section }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="field span-3">
                    <label class="field-label" for="programa">Programa de estudios</label>
                    @if ($isTeacher)
                        <input id="programa" type="text" class="input"
                               value="{{ $options['programs']->first()->name ?? config('institution.program') }}" disabled>
                    @else
                        <select id="programa" name="programa" class="select">
                            <option value="">Todos los programas</option>
                            @foreach ($options['programs'] as $program)
                                <option value="{{ $program->id }}" @selected((string) $filters['programa'] === (string) $program->id)>
                                    {{ $program->name }}
                                </option>
                            @endforeach
                        </select>
                    @endif
                </div>

                <div class="field span-3">
                    <label class="field-label" for="curso">Unidad didáctica</label>
                    @if ($isTeacher)
                        <input id="curso" type="text" class="input"
                               value="{{ $options['courses']->first()->name ?? '' }}" disabled>
                    @else
                        <select id="curso" name="curso" class="select">
                            <option value="">Todas las unidades</option>
                            @foreach ($options['courses'] as $course)
                                <option value="{{ $course->id }}" @selected((string) $filters['curso'] === (string) $course->id)>
                                    {{ $course->name }}
                                </option>
                            @endforeach
                        </select>
                    @endif
                </div>

                <div class="field span-3">
                    <label class="field-label" for="estudiante">Estudiante (para boleta individual)</label>
                    <select id="estudiante" name="estudiante" class="select">
                        <option value="">Todos los estudiantes</option>
                        @foreach ($options['students'] as $student)
                            <option value="{{ $student->id }}" @selected((string) $filters['estudiante'] === (string) $student->id)>
                                {{ $student->full_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="field span-3">
                    <label class="field-label" for="docente">Docente</label>
                    @if ($isTeacher)
                        <input id="docente" type="text" class="input" value="{{ $teacher->full_name }}" disabled>
                    @else
                        <select id="docente" name="docente" class="select">
                            <option value="">Todos los docentes</option>
                            @foreach ($options['teachers'] as $docente)
                                <option value="{{ $docente->id }}" @selected((string) $filters['docente'] === (string) $docente->id)>
                                    {{ $docente->full_name }}
                                </option>
                            @endforeach
                        </select>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="reports-actions">
        <p class="muted small">
            @if ($isTeacher)
                Se muestran únicamente tus cursos y estudiantes asignados.
            @else
                Se muestran todos los cursos del período seleccionado.
            @endif
        </p>

        <button type="submit" class="btn btn-primary">Consultar</button>
    </div>
</form>
