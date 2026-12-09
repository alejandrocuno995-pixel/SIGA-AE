<?php

namespace App\Services;

use Illuminate\Support\Collection;

/**
 * Cálculo de promedios ponderados.
 * Reutilizable desde controladores, reportes DomPDF (actas/boletas) y pruebas.
 */
class CalculoPromedioService
{
    /**
     * @param iterable   $criterios  Criterios de la carga lectiva
     * @param array|Collection $notas  [id_criterio => nota]
     * @return array{parcial: float, final: ?int, completo: bool, aprobado: ?bool}
     */
    public function calcular(iterable $criterios, array|Collection $notas): array
    {
        $criterios = collect($criterios);
        $notas = collect($notas);

        $base = $criterios->filter(fn ($c) => $c->estado && $c->es_calificable && $c->tipo !== 'RECUPERACION');

        $parcial = 0.0;
        $completo = $base->isNotEmpty();

        foreach ($base as $c) {
            $n = $notas->get($c->id_criterio);
            if ($n === null || $n === '') {
                $completo = false;
                continue;
            }
            $parcial += (float) $n * (float) $c->porcentaje / 100;
        }

        $parcial = round($parcial, 2);
        $final = null;

        if ($completo) {
            $final = $this->redondear($parcial);

            // La recuperación sustituye al promedio solo si lo mejora.
            $rec = $criterios->first(fn ($c) => $c->tipo === 'RECUPERACION' && $c->estado);
            if ($rec && ($nr = $notas->get($rec->id_criterio)) !== null && $nr !== '') {
                $final = max($final, $this->redondear((float) $nr));
            }
        }

        return [
            'parcial'  => $parcial,
            'final'    => $final,
            'completo' => $completo,
            'aprobado' => $final === null ? null : $final >= 11,
        ];
    }

    /** Redondeo institucional: 0.5 a favor del estudiante. */
    public function redondear(float $n): int
    {
        return (int) floor($n + 0.5 + 1e-9);
    }
}
