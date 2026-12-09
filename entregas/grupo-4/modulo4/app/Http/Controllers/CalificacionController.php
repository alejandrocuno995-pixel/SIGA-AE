<?php

namespace App\Http\Controllers;

use App\Http\Requests\GuardarNotasRequest;
use App\Models\Calificacion;
use App\Models\CargaLectiva;
use App\Models\CriterioEvaluacion;
use App\Models\Matricula;
use App\Services\CalculoPromedioService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CalificacionController extends Controller
{
    public function index(int $idCarga, CalculoPromedioService $calc)
    {
        $carga = CargaLectiva::with(['unidadDidactica', 'seccion', 'turno'])->findOrFail($idCarga);
        $this->autorizar($carga);

        $criterios = CriterioEvaluacion::activos()
            ->where('id_carga', $idCarga)
            ->where('es_calificable', true)
            ->orderBy('orden')->get();

        $matriculas = Matricula::with('estudiante')
            ->where('id_carga', $idCarga)
            ->get()
            ->sortBy(fn ($m) => $m->estudiante->apellidos . ' ' . $m->estudiante->nombres)
            ->values();

        // [id_matricula][id_criterio] => nota
        $notas = Calificacion::whereIn('id_matricula', $matriculas->pluck('id_matricula'))
            ->get()
            ->groupBy('id_matricula')
            ->map(fn ($g) => $g->pluck('nota', 'id_criterio'));

        $resumen = $matriculas->mapWithKeys(fn ($m) => [
            $m->id_matricula => $calc->calcular($criterios, $notas->get($m->id_matricula, collect())),
        ]);

        $sumaPesos = $criterios->where('tipo', '!=', 'RECUPERACION')->sum('porcentaje');

        return view('calificaciones.matriz', compact('carga', 'criterios', 'matriculas', 'notas', 'resumen', 'sumaPesos'));
    }

    public function store(GuardarNotasRequest $request, int $idCarga)
    {
        $carga = CargaLectiva::findOrFail($idCarga);
        $docente = $request->user()->docente;
        $idDocente = $docente?->id_docente ?? $carga->id_docente; // admin registra a nombre del docente titular

        $matriculas = Matricula::where('id_carga', $idCarga)->pluck('id_estudiante', 'id_matricula');
        $criterios = CriterioEvaluacion::activos()->where('id_carga', $idCarga)
            ->where('es_calificable', true)->pluck('id_criterio')->all();

        DB::transaction(function () use ($request, $matriculas, $criterios, $idDocente) {
            foreach ($request->input('notas') as $idMatricula => $porCriterio) {
                if (!$matriculas->has($idMatricula)) {
                    throw ValidationException::withMessages(['notas' => 'Matrícula no pertenece a esta carga lectiva.']);
                }

                foreach ($porCriterio as $idCriterio => $nota) {
                    if (!in_array((int) $idCriterio, $criterios, true)) {
                        throw ValidationException::withMessages(['notas' => 'Criterio no válido para esta carga lectiva.']);
                    }

                    if ($nota === null || $nota === '') {
                        Calificacion::where('id_matricula', $idMatricula)->where('id_criterio', $idCriterio)->delete();
                        continue;
                    }

                    Calificacion::updateOrCreate(
                        ['id_matricula' => $idMatricula, 'id_criterio' => $idCriterio],
                        [
                            'nota'           => $nota,
                            'id_docente'     => $idDocente,
                            'id_estudiante'  => $matriculas[$idMatricula], // derivado de la matrícula
                            'fecha_registro' => now(),
                        ]
                    );
                }
            }
        });

        return back()->with('ok', 'Calificaciones guardadas correctamente.');
    }

    private function autorizar(CargaLectiva $carga): void
    {
        $user = auth()->user();
        abort_unless(
            $user->hasRole('administrador') || ($user->docente && $user->docente->id_docente === $carga->id_docente),
            403
        );
    }
}
