<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CriterioEvaluacion extends Model
{
    protected $table = 'criterio_evaluacion';
    protected $primaryKey = 'id_criterio';

    public const TIPOS = [
        'CAPACIDAD'           => 'Capacidad',
        'INDICADOR'           => 'Indicador de logro',
        'EVALUACION_CONTINUA' => 'Evaluación continua',
        'EVALUACION_FINAL'    => 'Examen final',
        'RECUPERACION'        => 'Recuperación',
    ];

    protected $fillable = [
        'id_carga', 'tipo', 'nombre', 'numero_indicador', 'numero_nota',
        'porcentaje', 'orden', 'es_calificable', 'estado',
    ];

    protected $casts = [
        'porcentaje'     => 'decimal:2',
        'es_calificable' => 'boolean',
        'estado'         => 'boolean',
    ];

    public function cargaLectiva(): BelongsTo
    {
        return $this->belongsTo(CargaLectiva::class, 'id_carga', 'id_carga');
    }

    public function calificaciones(): HasMany
    {
        return $this->hasMany(Calificacion::class, 'id_criterio', 'id_criterio');
    }

    public function scopeActivos($q)
    {
        return $q->where('estado', true);
    }

    /** Criterios que forman parte del 100 % (excluye recuperación). */
    public function scopePonderados($q)
    {
        return $q->where('estado', true)
                 ->where('es_calificable', true)
                 ->where('tipo', '!=', 'RECUPERACION');
    }

    /** Suma de porcentajes ya asignados en una carga lectiva. */
    public static function porcentajeUsado(int $idCarga, ?int $exceptoId = null): float
    {
        return (float) static::ponderados()
            ->where('id_carga', $idCarga)
            ->when($exceptoId, fn ($q) => $q->where('id_criterio', '!=', $exceptoId))
            ->sum('porcentaje');
    }
}
