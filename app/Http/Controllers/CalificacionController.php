<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\AuthorizesReports;
use App\Http\Requests\GuardarNotasRequest;
use App\Models\CourseOffering;
use App\Models\Enrollment;
use App\Models\Grade;
use App\Services\AcademicService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CalificacionController extends Controller
{
    use AuthorizesReports;

    public function index(Request $request, CourseOffering $offering, AcademicService $academic)
    {
        $this->authorizeOffering($request, $offering);
        $offering->load(['course', 'period', 'evaluations']);
        $criteria = $offering->evaluations;
        $rows = collect($academic->offeringSummary($offering)['rows'])
            ->filter(fn ($row) => $row['enrollment']->status === Enrollment::STATUS_ENROLLED);

        return view('calificaciones.matriz', compact('offering', 'criteria', 'rows', 'academic'));
    }

    public function store(GuardarNotasRequest $request, CourseOffering $offering)
    {
        DB::transaction(function () use ($request, $offering) {
            $locked = CourseOffering::whereKey($offering->id)->lockForUpdate()->firstOrFail();
            $locked->ensureGradesAreOpen();
            $enrollments = $offering->enrollments()->where('status', Enrollment::STATUS_ENROLLED)->pluck('id')->all();
            $criteria = $offering->evaluations()->pluck('id')->all();
            foreach ($request->validated('notas') as $enrollmentId => $scores) {
                if (! in_array((int) $enrollmentId, $enrollments, true)) {
                    throw ValidationException::withMessages(['notas' => 'La matrícula no pertenece a los estudiantes activos de este curso.']);
                }
                foreach ($scores as $evaluationId => $score) {
                    if (! in_array((int) $evaluationId, $criteria, true)) {
                        throw ValidationException::withMessages(['notas' => 'El criterio no pertenece a este curso o no está activo.']);
                    }
                    $key = ['enrollment_id' => (int) $enrollmentId, 'evaluation_id' => (int) $evaluationId];
                    if ($score === null || $score === '') {
                        Grade::where($key)->delete();
                    } else {
                        Grade::updateOrCreate($key, ['score' => $score]);
                    }
                }
            }
        });
        if ($request->expectsJson()) {
            return response()->json(['message' => 'Calificaciones guardadas correctamente.']);
        }

        return back()->with('status', 'Calificaciones guardadas correctamente.');
    }
}
