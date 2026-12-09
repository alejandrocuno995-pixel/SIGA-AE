<?php

namespace App\Http\Controllers;

use App\Http\Requests\CriterioEvaluacionRequest;
use App\Models\CargaLectiva;
use App\Models\CriterioEvaluacion;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CriterioEvaluacionController extends Controller
{
    public function index(int $idCarga)
    {
        $carga = CargaLectiva::with(['unidadDidactica', 'seccion', 'turno'])->findOrFail($idCarga);
        $this->autorizar($carga);

        $criterios = CriterioEvaluacion::where('id_carga', $idCarga)->orderBy('orden')->get();
        $usado = CriterioEvaluacion::porcentajeUsado($idCarga);

        return view('criterios.index', compact('carga', 'criterios', 'usado'));
    }

    public function store(CriterioEvaluacionRequest $request, int $idCarga)
    {
        DB::transaction(function () use ($request, $idCarga) {
            // Bloqueo para evitar condiciones de carrera al sumar porcentajes
            DB::table('criterio_evaluacion')->where('id_carga', $idCarga)->lockForUpdate()->get();

            $data = $this->normalizar($request->validated());
            $this->validarSuma($idCarga, $data);

            CriterioEvaluacion::create($data + ['id_carga' => $idCarga]);
        });

        return back()->with('ok', 'Criterio registrado correctamente.');
    }

    public function edit(int $idCarga, int $criterio)
    {
        $carga = CargaLectiva::findOrFail($idCarga);
        $this->autorizar($carga);
        $criterio = CriterioEvaluacion::where('id_carga', $idCarga)->findOrFail($criterio);

        return view('criterios.edit', compact('carga', 'criterio'));
    }

    public function update(CriterioEvaluacionRequest $request, int $idCarga, int $criterio)
    {
        DB::transaction(function () use ($request, $idCarga, $criterio) {
            DB::table('criterio_evaluacion')->where('id_carga', $idCarga)->lockForUpdate()->get();

            $modelo = CriterioEvaluacion::where('id_carga', $idCarga)->findOrFail($criterio);
            $data = $this->normalizar($request->validated());
            $this->validarSuma($idCarga, $data, $modelo->id_criterio);

            $modelo->update($data);
        });

        return redirect()->route('criterios.index', $idCarga)->with('ok', 'Criterio actualizado.');
    }

    public function destroy(int $idCarga, int $criterio)
    {
        $carga = CargaLectiva::findOrFail($idCarga);
        $this->autorizar($carga);

        $modelo = CriterioEvaluacion::where('id_carga', $idCarga)->findOrFail($criterio);

        if ($modelo->calificaciones()->exists()) {
            $modelo->update(['estado' => false]); // se conserva el historial de notas
            $msg = 'El criterio tiene notas registradas: fue desactivado en lugar de eliminado.';
        } else {
            $modelo->delete();
            $msg = 'Criterio eliminado.';
        }

        return back()->with('ok', $msg);
    }

    /* ------------------------------------------------------------------ */

    private function normalizar(array $data): array
    {
        // La recuperación no pondera en el 100 %
        if ($data['tipo'] === 'RECUPERACION') {
            $data['porcentaje'] = 0;
        }
        return $data;
    }

    private function validarSuma(int $idCarga, array $data, ?int $exceptoId = null): void
    {
        $cuenta = $data['tipo'] !== 'RECUPERACION' && ($data['es_calificable'] ?? true) && ($data['estado'] ?? true);
        if (!$cuenta) {
            return;
        }

        $total = CriterioEvaluacion::porcentajeUsado($idCarga, $exceptoId) + (float) $data['porcentaje'];

        if ($total > 100.0001) {
            throw ValidationException::withMessages([
                'porcentaje' => 'La suma de ponderaciones sería ' . number_format($total, 2) . ' %; no puede superar 100 %.',
            ]);
        }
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
