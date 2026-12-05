<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseOffering;
use App\Models\Enrollment;
use App\Models\Period;
use App\Models\Program;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AcademicController extends Controller
{
    /**
     * "Configuración académica": períodos, programas, cursos, secciones y matrículas.
     */
    public function index(): View
    {
        return view('admin.academic.index', [
            'periods' => Period::withCount('offerings')->orderByDesc('name')->get(),
            'programs' => Program::withCount('courses')->orderBy('name')->get(),
            'courses' => Course::with('program')->withCount('offerings')->orderBy('name')->get(),
            'offerings' => CourseOffering::with(['course.program', 'period', 'teacher'])
                ->withEnrolledCount()
                ->orderByDesc('period_id')
                ->get(),
            'teachers' => User::whereHas('roles', fn ($q) => $q->where('slug', 'docente'))
                ->orderBy('last_name')
                ->get(),
            'students' => User::whereHas('roles', fn ($q) => $q->where('slug', 'estudiante'))
                ->orderBy('username')
                ->get(),
            'enrollments' => Enrollment::with('student', 'offering.course')
                ->orderByDesc('id')
                ->get(),
        ]);
    }

    public function storePeriod(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:20', Rule::unique('periods', 'name')],
            'starts_on' => ['required', 'date'],
            'ends_on' => ['required', 'date', 'after:starts_on'],
        ], [], [
            'name' => 'nombre del período',
            'starts_on' => 'fecha de inicio',
            'ends_on' => 'fecha de fin',
        ]);

        Period::create($validated + ['is_current' => false]);

        return back()->with('status', 'El período académico se registró correctamente.');
    }

    /**
     * Marca un período como vigente.
     */
    public function setCurrentPeriod(Period $period): RedirectResponse
    {
        Period::where('id', '!=', $period->id)->update(['is_current' => false]);
        $period->update(['is_current' => true]);

        return back()->with('status', "El período vigente ahora es {$period->name}.");
    }

    public function storeCourse(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'program_id' => ['required', 'integer', 'exists:programs,id'],
            'name' => [
                'required', 'string', 'max:120',
                Rule::unique('courses', 'name')->where('program_id', $request->input('program_id')),
            ],
            'code' => ['required', 'string', 'max:20'],
        ], [], [
            'program_id' => 'programa de estudios',
            'name' => 'unidad didáctica',
            'code' => 'código',
        ]);

        Course::create($validated);

        return back()->with('status', 'La unidad didáctica se registró correctamente.');
    }

    public function storeOffering(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'course_id' => ['required', 'integer', 'exists:courses,id'],
            'period_id' => ['required', 'integer', 'exists:periods,id'],
            'teacher_id' => ['required', 'integer', 'exists:users,id'],
            'semester' => ['required', 'string', 'max:20'],
            'section' => ['required', 'string', 'max:30'],
            'turn' => ['required', 'string', 'max:30'],
        ], [], [
            'course_id' => 'unidad didáctica',
            'period_id' => 'período',
            'teacher_id' => 'docente',
            'semester' => 'semestre',
            'section' => 'sección',
            'turn' => 'turno',
        ]);

        $exists = CourseOffering::where('course_id', $validated['course_id'])
            ->where('period_id', $validated['period_id'])
            ->where('section', $validated['section'])
            ->exists();

        if ($exists) {
            return back()->withErrors([
                'offering' => 'Ese curso ya tiene una sección con el mismo nombre en el período seleccionado.',
            ]);
        }

        $offering = CourseOffering::create($validated);

        // Se crean las evaluaciones por defecto (30 % / 40 % / 30 %).
        foreach ([['Parcial 1', 30, 1], ['Parcial 2', 40, 2], ['Final', 30, 3]] as [$name, $weight, $order]) {
            $offering->evaluations()->create([
                'name' => $name,
                'weight' => $weight,
                'sort_order' => $order,
            ]);
        }

        return back()->with('status', 'El curso se aperturó correctamente.');
    }

    public function storeEnrollment(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'course_offering_id' => ['required', 'integer', 'exists:course_offerings,id'],
            'student_id' => ['required', 'integer', 'exists:users,id'],
        ], [], [
            'course_offering_id' => 'curso',
            'student_id' => 'estudiante',
        ]);

        $exists = Enrollment::where('course_offering_id', $validated['course_offering_id'])
            ->where('student_id', $validated['student_id'])
            ->exists();

        if ($exists) {
            return back()->withErrors(['enrollment' => 'El estudiante ya está matriculado en ese curso.']);
        }

        Enrollment::create($validated + ['status' => Enrollment::STATUS_ENROLLED]);

        return back()->with('status', 'El estudiante se matriculó correctamente.');
    }

    public function destroyEnrollment(Enrollment $enrollment): RedirectResponse
    {
        $enrollment->delete();

        return back()->with('status', 'La matrícula se retiró correctamente.');
    }
}
