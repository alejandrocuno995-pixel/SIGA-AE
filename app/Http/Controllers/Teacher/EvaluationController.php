<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\CourseOffering;
use App\Models\Enrollment;
use App\Models\Evaluation;
use App\Models\Grade;
use App\Services\AcademicService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EvaluationController extends Controller
{
    public function __construct(private readonly AcademicService $academic) {}

    /**
     * Registro de calificaciones por evaluación.
     */
    public function index(Request $request): View
    {
        $offerings = $this->offerings($request);

        $offering = $offerings->firstWhere('id', (int) $request->query('curso')) ?? $offerings->first();

        $evaluations = $offering ? $offering->evaluations()->get() : collect();
        $evaluation = $evaluations->firstWhere('id', (int) $request->query('evaluacion')) ?? $evaluations->first();

        $enrollments = $offering
            ? $offering->enrollments()
                ->with('student')
                ->where('status', Enrollment::STATUS_ENROLLED)
                ->get()
                ->sortBy(fn (Enrollment $e) => $e->student->username)
                ->values()
            : collect();

        $grades = $evaluation
            ? Grade::where('evaluation_id', $evaluation->id)->get()->keyBy('enrollment_id')
            : collect();

        $summary = $offering ? $this->academic->offeringSummary($offering) : ['rows' => [], 'counts' => []];

        return view('teacher.evaluations.index', [
            'offerings' => $offerings,
            'offering' => $offering,
            'evaluations' => $evaluations,
            'evaluation' => $evaluation,
            'enrollments' => $enrollments,
            'grades' => $grades,
            'summary' => collect($summary['rows'])->keyBy(fn ($row) => $row['enrollment']->id),
        ]);
    }

    /**
     * Guarda las notas de una evaluación.
     */
    public function store(Request $request, Evaluation $evaluation): RedirectResponse
    {
        $offering = CourseOffering::where('id', $evaluation->course_offering_id)
            ->where('teacher_id', $request->user()->id)
            ->firstOrFail();

        $validated = $request->validate([
            'scores' => ['array'],
            'scores.*' => ['nullable', 'numeric', 'min:0', 'max:20'],
        ], [
            'scores.*.numeric' => 'La nota debe ser un número entre 0 y 20.',
            'scores.*.min' => 'La nota no puede ser menor que 0.',
            'scores.*.max' => 'La nota no puede ser mayor que 20.',
        ], [
            'scores' => 'notas',
        ]);

        $enrollmentIds = $offering->enrollments()
            ->where('status', Enrollment::STATUS_ENROLLED)
            ->pluck('id');

        foreach ($validated['scores'] ?? [] as $enrollmentId => $score) {
            if (! $enrollmentIds->contains((int) $enrollmentId)) {
                continue;
            }

            Grade::updateOrCreate(
                ['enrollment_id' => (int) $enrollmentId, 'evaluation_id' => $evaluation->id],
                ['score' => $score === '' ? null : $score]
            );
        }

        return redirect()
            ->route('teacher.evaluations.index', [
                'curso' => $offering->id,
                'evaluacion' => $evaluation->id,
            ])
            ->with('status', "Las notas de «{$evaluation->name}» se guardaron correctamente.");
    }

    private function offerings(Request $request)
    {
        return CourseOffering::with(['course', 'period', 'teacher', 'evaluations'])
            ->withCount(['enrollments as enrolled_count' => fn ($q) => $q->where('status', 'matriculado')])
            ->forTeacher($request->user())
            ->get();
    }
}
