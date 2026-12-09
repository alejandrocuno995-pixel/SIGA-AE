<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\AttendanceRecord;
use App\Models\AttendanceSession;
use App\Models\CourseOffering;
use App\Models\Enrollment;
use App\Services\AcademicService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function __construct(private readonly AcademicService $academic) {}

    /**
     * Registro de asistencia de una sesión de clase.
     */
    public function index(Request $request): View
    {
        $offerings = $this->offerings($request);

        $offering = $offerings->firstWhere('id', (int) $request->query('curso')) ?? $offerings->first();

        $sessions = $offering ? $offering->attendanceSessions()->get() : collect();
        $session = $sessions->firstWhere('id', (int) $request->query('sesion')) ?? $sessions->last();

        $enrollments = $offering
            ? $offering->enrollments()
                ->with('student')
                ->where('status', Enrollment::STATUS_ENROLLED)
                ->get()
                ->sortBy(fn (Enrollment $e) => $e->student->username)
                ->values()
            : collect();

        $records = $session ? $session->records()->get()->keyBy('enrollment_id') : collect();

        $summary = $offering ? $this->academic->attendanceReport($offering) : ['sessionCount' => 0, 'rows' => []];

        return view('teacher.attendance.index', [
            'offerings' => $offerings,
            'offering' => $offering,
            'sessions' => $sessions,
            'session' => $session,
            'enrollments' => $enrollments,
            'records' => $records,
            'summary' => $summary,
            'statuses' => AttendanceRecord::LABELS,
        ]);
    }

    /**
     * Apertura de una nueva sesión de clase.
     */
    public function storeSession(Request $request): RedirectResponse
    {
        $offering = $this->offeringOrFail($request, $request->integer('course_offering_id'));

        $validated = $request->validate([
            'date' => ['required', 'date'],
            'number' => ['nullable', 'integer', 'min:1', 'max:65535'],
            'topic' => ['nullable', 'string', 'max:120'],
        ], [], [
            'date' => 'fecha',
            'topic' => 'tema',
        ]);

        $session = DB::transaction(function () use ($offering, $validated) {
            CourseOffering::whereKey($offering->id)->lockForUpdate()->firstOrFail();
            $number = $validated['number'] ?? ((int) $offering->attendanceSessions()->max('number') + 1);
            if ($number > 65535 || $offering->attendanceSessions()->where('number', $number)->exists()) {
                throw ValidationException::withMessages(['number' => 'El número de sesión ya existe o está fuera del rango permitido.']);
            }

            return $offering->attendanceSessions()->create([
                'number' => $number, 'date' => $validated['date'], 'topic' => $validated['topic'] ?? null,
            ]);
        });
        $number = $session->number;

        return redirect()
            ->route('teacher.attendance.index', ['curso' => $offering->id, 'sesion' => $session->id])
            ->with('status', "La sesión {$number} se registró correctamente.");
    }

    /**
     * Guarda la asistencia de la sesión seleccionada.
     */
    public function storeRecords(Request $request, AttendanceSession $session): RedirectResponse
    {
        $offering = $this->offeringOrFail($request, $session->course_offering_id);

        $validated = $request->validate([
            'statuses' => ['required', 'array'],
            'statuses.*' => ['required', Rule::in(array_keys(AttendanceRecord::LABELS))],
        ], [], [
            'statuses' => 'asistencia',
        ]);

        DB::transaction(function () use ($offering, $session, $validated) {
            CourseOffering::whereKey($offering->id)->lockForUpdate()->firstOrFail();
            $enrollmentIds = $offering->enrollments()->where('status', Enrollment::STATUS_ENROLLED)->pluck('id')->all();
            foreach ($validated['statuses'] as $enrollmentId => $status) {
                if (! in_array((int) $enrollmentId, $enrollmentIds, true)) {
                    throw ValidationException::withMessages(['statuses' => 'La matrícula no pertenece a los estudiantes activos de este curso.']);
                }
                $data = ['status' => $status];
                if ($status !== AttendanceRecord::ABSENT_JUSTIFIED) {
                    $data += ['justification' => null, 'justification_document_number' => null, 'justified_by' => null, 'justified_at' => null];
                }
                AttendanceRecord::updateOrCreate(
                    ['attendance_session_id' => $session->id, 'enrollment_id' => (int) $enrollmentId], $data
                );
            }
        });

        return redirect()
            ->route('teacher.attendance.index', ['curso' => $offering->id, 'sesion' => $session->id])
            ->with('status', 'La asistencia de la sesión se guardó correctamente.');
    }

    /**
     * Cursos del docente autenticado en el período vigente.
     */
    private function offerings(Request $request)
    {
        return CourseOffering::with(['course', 'period', 'teacher'])
            ->withCount(['attendanceSessions', 'enrollments as enrolled_count' => fn ($q) => $q->where('status', 'matriculado')])
            ->forTeacher($request->user())
            ->get();
    }

    /**
     * Verifica que el curso pertenezca al docente autenticado.
     */
    private function offeringOrFail(Request $request, int $offeringId): CourseOffering
    {
        return CourseOffering::where('id', $offeringId)
            ->where('teacher_id', $request->user()->id)
            ->firstOrFail();
    }
}
