<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Evaluation extends Model
{
    public const TYPES = [
        'CAPACIDAD' => 'Capacidad',
        'INDICADOR' => 'Indicador',
        'EVALUACION_CONTINUA' => 'Evaluación continua',
        'EVALUACION_FINAL' => 'Evaluación final',
        'RECUPERACION' => 'Recuperación',
    ];

    protected $fillable = [
        'course_offering_id', 'name', 'weight', 'sort_order', 'type',
        'indicator_number', 'grade_number', 'is_gradable', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'weight' => 'float',
            'sort_order' => 'integer',
            'indicator_number' => 'integer',
            'grade_number' => 'integer',
            'is_gradable' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function offering(): BelongsTo
    {
        return $this->belongsTo(CourseOffering::class, 'course_offering_id');
    }

    public function grades(): HasMany
    {
        return $this->hasMany(Grade::class);
    }
}
