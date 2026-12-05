<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Course;
use App\Models\CourseOffering;
use App\Models\Enrollment;
use App\Models\Period;
use App\Models\Program;
use App\Models\User;
use Illuminate\Http\Request;

/**
 * Filtros y filas compartidas por los centros de reportes del administrador
 * y del docente.
 */
trait BuildsReports
{
    /**
     * @return array<string, mixed>
     */
    protected function reportFilters(Request $request): array
    {
        return [
            'tipo' => (string) $request->query('tipo', 'todos'),
            // Sin parámetros se usa el período vigente; con el filtro vacío, todos.
            'periodo' => $request->has('periodo')
                ? ($request->query('periodo') ?: null)
                : Period::current()?->id,
            'seccion' => $request->query('seccion'),
            'programa' => $request->query('programa'),
            'curso' => $request->query('curso'),
            'estudiante' => $request->query('estudiante'),
            'docente' => $request->query('docente'),
        ];
    }

    /**
     * Opciones disponibles para los filtros.
     *
     * @return array<string, mixed>
     */
    protected function reportOptions(?User $teacher = null): array
    {
        return [
            'periods' => Period::orderByDesc('name')->get(),
            'programs' => Program::orderBy('name')->get(),
            'courses' => Course::orderBy('name')->get(),
            'students' => User::whereHas('roles', fn ($q) => $q->where('slug', 'estudiante'))
                ->orderBy('username')
                ->get(),
            'teachers' => User::whereHas('roles', fn ($q) => $q->where('slug', 'docente'))
                ->when($teacher, fn ($q) => $q->where('id', $teacher->id))
                ->orderBy('last_name')
                ->get(),
            'sections' => CourseOffering::query()
                ->when($teacher, fn ($q) => $q->where('teacher_id', $teacher->id))
                ->distinct()
                ->orderBy('section')
                ->pluck('section'),
            'types' => [
                'todos' => 'Todos los reportes',
                'acta' => 'Acta de evaluación',
                'boleta' => 'Boleta individual',
                'asistencia' => 'Reporte de asistencia',
            ],
        ];
    }

    /**
     * Filas de la tabla de resultados.
     *
     * @param  array<string, mixed>  $filters
     * @return array<int, array<string, string>>
     */
    protected function reportRows(array $filters, ?User $teacher = null): array
    {
        $type = $filters['tipo'];

        $offerings = CourseOffering::query()
            ->with(['course', 'period', 'teacher'])
            ->when($teacher, fn ($q) => $q->where('teacher_id', $teacher->id))
            ->when($filters['periodo'], fn ($q, $v) => $q->where('period_id', $v))
            ->when($filters['seccion'], fn ($q, $v) => $q->where('section', $v))
            ->when($filters['curso'], fn ($q, $v) => $q->where('course_id', $v))
            ->when($filters['programa'], fn ($q, $v) => $q->whereHas(
                'course',
                fn ($qq) => $qq->where('program_id', $v)
            ))
            ->when($filters['docente'], fn ($q, $v) => $q->where('teacher_id', $v))
            ->orderBy('period_id')
            ->orderBy('course_id')
            ->get();

        $rows = [];

        foreach ($offerings as $offering) {
            $period = $offering->period->name;
            $section = $offering->section;

            if (in_array($type, ['todos', 'acta'], true)) {
                $rows[] = [
                    'report' => 'Acta de evaluación',
                    'target' => $offering->course->name,
                    'period' => $period,
                    'section' => $section,
                    'url' => route('reports.acta', $offering),
                ];
            }

            if (in_array($type, ['todos', 'boleta'], true)) {
                $enrollments = Enrollment::with('student')
                    ->where('course_offering_id', $offering->id)
                    ->where('status', Enrollment::STATUS_ENROLLED)
                    ->when($filters['estudiante'], fn ($q, $v) => $q->where('student_id', $v))
                    ->get()
                    ->sortBy(fn (Enrollment $enrollment) => $enrollment->student->username);

                foreach ($enrollments as $enrollment) {
                    $rows[] = [
                        'report' => 'Boleta individual',
                        'target' => $enrollment->student->full_name,
                        'period' => $period,
                        'section' => $section,
                        'url' => route('reports.boleta.pdf', $enrollment),
                    ];
                }
            }

            if (in_array($type, ['todos', 'asistencia'], true)) {
                $rows[] = [
                    'report' => 'Reporte de asistencia',
                    'target' => $offering->course->name,
                    'period' => $period,
                    'section' => $section,
                    'url' => route('reports.attendance', $offering),
                ];
            }
        }

        return $rows;
    }
}
