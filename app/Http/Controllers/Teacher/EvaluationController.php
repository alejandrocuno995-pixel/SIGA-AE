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
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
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
            'deadlineRequests' => $offering ? $offering->gradingExtensionRequests()->with('reviewer')->latest()->get() : collect(),
            'deadlineEvents' => $offering ? $offering->gradingDeadlineEvents()->with('actor')->latest('id')->limit(20)->get() : collect(),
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
     * Agrega una evaluación y conserva una distribución total de 100 %.
     */
    public function storeEvaluation(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'course_offering_id' => ['required', 'integer'],
            'name' => ['required', 'string', 'max:150'],
            'weight' => ['required', 'numeric', 'min:0.01', 'max:100', 'decimal:0,2'],
            'weights' => ['sometimes', 'array'],
            'weights.*' => ['required', 'numeric', 'min:0.01', 'max:100', 'decimal:0,2'],
        ], [], [
            'course_offering_id' => 'curso',
            'name' => 'nombre de la evaluación',
            'weight' => 'porcentaje de la nueva evaluación',
            'weights.*' => 'porcentaje de la evaluación existente',
        ]);

        $evaluation = DB::transaction(function () use ($validated, $request) {
            $offering = CourseOffering::forTeacher($request->user())
                ->whereKey($validated['course_offering_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $offering->ensureGradesAreOpen();
            $all = Evaluation::where('course_offering_id', $offering->id)->get();
            $existing = $offering->evaluations()->where('type', '!=', 'RECUPERACION')->get();
            $weights = $validated['weights'] ?? [];

            if (count($weights) !== $existing->count()
                || $existing->contains(fn (Evaluation $item) => ! array_key_exists($item->id, $weights))) {
                throw ValidationException::withMessages([
                    'weights' => 'Revisa los porcentajes de todas las evaluaciones del curso. Si otro docente realizó cambios, actualiza la página.',
                ]);
            }

            if (abs(array_sum($weights) + (float) $validated['weight'] - 100) > 0.001) {
                throw ValidationException::withMessages([
                    'weight' => 'Los porcentajes de las evaluaciones existentes y la nueva deben sumar 100 %.',
                ]);
            }

            $name = trim($validated['name']);
            if ($name === '' || $all->contains(fn (Evaluation $item) => mb_strtolower(trim($item->name)) === mb_strtolower($name))) {
                throw ValidationException::withMessages([
                    'name' => 'Escribe un nombre de evaluación que no se repita en este curso.',
                ]);
            }

            $order = (int) ($all->max('sort_order') ?? 0) + 1;
            if ($order > 999) {
                throw ValidationException::withMessages([
                    'name' => 'Este curso alcanzó el límite de evaluaciones.',
                ]);
            }

            foreach ($existing as $item) {
                $item->update(['weight' => (float) $weights[$item->id]]);
            }

            return $offering->evaluations()->create([
                'name' => $name,
                'weight' => (float) $validated['weight'],
                'sort_order' => $order,
            ]);
        });

        return redirect()
            ->route('teacher.evaluations.index', [
                'curso' => $evaluation->course_offering_id,
                'evaluacion' => $evaluation->id,
            ])
            ->with('status', "La evaluación «{$evaluation->name}» se agregó correctamente. Ya puedes registrar sus notas.");
    }

    /**
     * Guarda las notas de una evaluación.
     */
    public function store(Request $request, Evaluation $evaluation): RedirectResponse
    {
        $offering = CourseOffering::where('id', $evaluation->course_offering_id)
            ->where('teacher_id', $request->user()->id)
            ->firstOrFail();

        abort_unless($evaluation->is_active && $evaluation->is_gradable, 404);

        $validated = $request->validate([
            'scores' => ['array'],
            'scores.*' => ['nullable', 'numeric', 'min:0', 'max:20', 'decimal:0,2'],
        ], [
            'scores.*.numeric' => 'La nota debe ser un número entre 0 y 20.',
            'scores.*.min' => 'La nota no puede ser menor que 0.',
            'scores.*.max' => 'La nota no puede ser mayor que 20.',
        ], [
            'scores' => 'notas',
        ]);

        DB::transaction(function () use ($offering, $evaluation, $validated) {
            $locked = CourseOffering::whereKey($offering->id)->lockForUpdate()->firstOrFail();
            $locked->ensureGradesAreOpen();
            $evaluation->refresh();
            abort_unless($evaluation->is_active && $evaluation->is_gradable, 404);
            $enrollmentIds = $offering->enrollments()->where('status', Enrollment::STATUS_ENROLLED)->pluck('id')->all();
            foreach ($validated['scores'] ?? [] as $enrollmentId => $score) {
                if (! in_array((int) $enrollmentId, $enrollmentIds, true)) {
                    throw ValidationException::withMessages(['scores' => 'La matrícula no pertenece a los estudiantes activos de este curso.']);
                }
                $key = ['enrollment_id' => (int) $enrollmentId, 'evaluation_id' => $evaluation->id];
                if ($score === null || $score === '') {
                    Grade::where($key)->delete();
                } else {
                    Grade::updateOrCreate($key, ['score' => $score]);
                }
            }
        });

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
