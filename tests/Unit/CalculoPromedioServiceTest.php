<?php

namespace Tests\Unit;

use App\Services\CalculoPromedioService;
use PHPUnit\Framework\TestCase;

class CalculoPromedioServiceTest extends TestCase
{
    private function c(int $id, float $p, string $tipo = 'EVALUACION_CONTINUA'): object
    {
        return (object) ['id_criterio' => $id, 'porcentaje' => $p, 'tipo' => $tipo, 'estado' => true, 'es_calificable' => true];
    }

    public function test_promedio_ponderado_y_redondeo(): void
    {
        $s = new CalculoPromedioService();
        $r = $s->calcular([$this->c(1, 40), $this->c(2, 60)], [1 => 10, 2 => 11]);
        $this->assertSame(10.6, $r['parcial']);
        $this->assertSame(11, $r['final']);
    }

    public function test_medio_punto_a_favor_del_estudiante(): void
    {
        $s = new CalculoPromedioService();
        $r = $s->calcular([$this->c(1, 50), $this->c(2, 50)], [1 => 10, 2 => 11]);
        $this->assertSame(11, $r['final']);
    }

    public function test_sin_notas_completas_no_hay_final(): void
    {
        $s = new CalculoPromedioService();
        $r = $s->calcular([$this->c(1, 50), $this->c(2, 50)], [1 => 14]);
        $this->assertNull($r['final']);
        $this->assertFalse($r['completo']);
    }

    public function test_recuperacion_solo_si_mejora(): void
    {
        $s = new CalculoPromedioService();
        $crit = [$this->c(1, 100), $this->c(9, 0, 'RECUPERACION')];
        $this->assertSame(12, $s->calcular($crit, [1 => 8, 9 => 12])['final']);
        $this->assertSame(15, $s->calcular($crit, [1 => 15, 9 => 12])['final']);
    }
}
