<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\AuthorizesReports;
use App\Http\Requests\CriterioEvaluacionRequest;
use App\Models\CourseOffering;
use App\Models\Evaluation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CriterioEvaluacionController extends Controller
{
    use AuthorizesReports;

    public function index(Request $request, CourseOffering $offering)
    {
        $this->authorizeOffering($request, $offering);
        $criteria = Evaluation::where('course_offering_id', $offering->id)->withCount('grades')->orderBy('sort_order')->orderBy('id')->get();
        $editing = $request->filled('editar') ? $criteria->firstWhere('id', $request->integer('editar')) : null;
        abort_if($request->filled('editar') && ! $editing, 404);

        return view('criterios.index', compact('offering', 'criteria', 'editing'));
    }

    public function store(CriterioEvaluacionRequest $request, CourseOffering $offering)
    {
        $this->save($offering, $request->validated());

        return redirect()->route('criterios.index', $offering)->with('status', 'Criterio agregado correctamente.');
    }

    public function update(CriterioEvaluacionRequest $request, CourseOffering $offering, Evaluation $evaluation)
    {
        abort_unless($evaluation->course_offering_id === $offering->id, 404);
        $this->save($offering, $request->validated(), $evaluation);

        return redirect()->route('criterios.index', $offering)->with('status', 'Criterio actualizado correctamente.');
    }

    private function save(CourseOffering $offering, array $data, ?Evaluation $evaluation = null): void
    {
        DB::transaction(function () use ($offering, $data, $evaluation) {
            $locked = CourseOffering::whereKey($offering->id)->lockForUpdate()->firstOrFail();
            $locked->ensureGradesAreOpen();
            $others = Evaluation::where('course_offering_id', $offering->id)
                ->when($evaluation, fn ($q) => $q->whereKeyNot($evaluation->id))->get();
            if ($others->contains(fn ($item) => mb_strtolower(trim($item->name)) === mb_strtolower(trim($data['name'])))) {
                throw ValidationException::withMessages(['name' => 'Ya existe un criterio con ese nombre en el curso.']);
            }
            $counts = $data['is_active'] && $data['is_gradable'] && $data['type'] !== 'RECUPERACION';
            $total = $others->where('is_active', true)->where('is_gradable', true)->where('type', '!=', 'RECUPERACION')->sum('weight');
            if (($counts && (float) $data['weight'] <= 0) || $total + ($counts ? (float) $data['weight'] : 0) > 100.001) {
                throw ValidationException::withMessages(['weight' => 'Las evaluaciones calificables deben tener porcentaje positivo y su suma no puede superar 100 %. Ajusta los porcentajes existentes.']);
            }
            if ($data['is_active'] && $data['is_gradable'] && $data['type'] === 'RECUPERACION'
                && $others->where('is_active', true)->where('is_gradable', true)->contains('type', 'RECUPERACION')) {
                throw ValidationException::withMessages(['type' => 'Ya existe una recuperación activa en este curso.']);
            }
            $data['name'] = trim($data['name']);
            if ($evaluation) {
                $evaluation->update($data);
            } else {
                Evaluation::create($data + ['course_offering_id' => $offering->id]);
            }
        });
    }

    public function destroy(Request $request, CourseOffering $offering, Evaluation $evaluation)
    {
        $this->authorizeOffering($request, $offering);
        abort_unless($evaluation->course_offering_id === $offering->id, 404);
        $message = DB::transaction(function () use ($offering, $evaluation) {
            $locked = CourseOffering::whereKey($offering->id)->lockForUpdate()->firstOrFail();
            $locked->ensureGradesAreOpen();
            if ($evaluation->grades()->exists()) {
                $evaluation->update(['is_active' => false]);

                return 'El criterio se desactivó y sus notas se conservaron.';
            }
            $evaluation->delete();

            return 'Criterio eliminado correctamente.';
        });

        return redirect()->route('criterios.index', $offering)->with('status', $message);
    }
}
