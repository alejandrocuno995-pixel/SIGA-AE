<?php

namespace App\Services;

use Illuminate\Support\Collection;

/** Adaptación del servicio entregado por Jack; admite los criterios originales. */
class CalculoPromedioService
{
    public function __construct(private readonly int $passingGrade = 13) {}

    public function calcular(iterable $criterios, array|Collection $notas): array
    {
        $criterios = collect($criterios);
        $notas = collect($notas);
        $base = $criterios->filter(fn ($c) => $c->estado && $c->es_calificable && $c->tipo !== 'RECUPERACION');
        $parcial = 0.0;
        $completo = $base->isNotEmpty() && abs((float) $base->sum('porcentaje') - 100) < 0.001;

        foreach ($base as $criterio) {
            $nota = $notas->get($criterio->id_criterio);
            if ($nota === null || $nota === '') {
                $completo = false;
                continue;
            }
            $parcial += (float) $nota * (float) $criterio->porcentaje / 100;
        }

        $parcial = round($parcial, 2);
        $final = $completo ? $this->redondear($parcial) : null;
        $recuperacion = $criterios->first(fn ($c) => $c->tipo === 'RECUPERACION' && $c->estado && $c->es_calificable);
        if ($final !== null && $recuperacion) {
            $nota = $notas->get($recuperacion->id_criterio);
            if ($nota !== null && $nota !== '') $final = max($final, $this->redondear((float) $nota));
        }

        return [
            'parcial' => $parcial, 'final' => $final, 'completo' => $completo,
            'aprobado' => $final === null ? null : $final >= $this->passingGrade,
        ];
    }

    public function redondear(float $nota): int
    {
        return (int) floor($nota + 0.5 + 1e-9);
    }
}
