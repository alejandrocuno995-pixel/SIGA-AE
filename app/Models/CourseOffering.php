<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Validation\ValidationException;

class CourseOffering extends Model
{
    protected $fillable = [
        'course_id', 'period_id', 'teacher_id', 'semester', 'section', 'turn',
        'grading_enabled', 'grading_starts_on', 'grading_ends_on',
        'grading_admin_ends_on', 'grading_teacher_extended_at',
    ];

    protected function casts(): array
    {
        return ['grading_enabled' => 'boolean', 'grading_starts_on' => 'date', 'grading_ends_on' => 'date',
            'grading_admin_ends_on' => 'date', 'grading_teacher_extended_at' => 'datetime'];
    }

    public function canTeacherExtend(): bool
    {
        return $this->grading_enabled && $this->grading_admin_ends_on && $this->grading_ends_on
            && ! $this->grading_teacher_extended_at
            && $this->grading_ends_on->eq($this->grading_admin_ends_on)
            && $this->grading_admin_ends_on->copy()->addDay()->gte(today());
    }

    public function gradingExtensionRequests(): HasMany
    {
        return $this->hasMany(GradingExtensionRequest::class);
    }

    public function gradingDeadlineEvents(): HasMany
    {
        return $this->hasMany(GradingDeadlineEvent::class);
    }

    public function gradesAreOpen(): bool
    {
        $today = today();

        return $this->grading_enabled
            && (! $this->grading_starts_on || $today->gte($this->grading_starts_on))
            && (! $this->grading_ends_on || $today->lte($this->grading_ends_on));
    }

    public function ensureGradesAreOpen(): void
    {
        if (! $this->gradesAreOpen()) {
            throw ValidationException::withMessages([
                'grading' => 'El registro de notas está cerrado. Consulta al administrador el plazo habilitado.',
            ]);
        }
    }

    /* ---------------------------------------------------------------------
     | Relaciones
     | ------------------------------------------------------------------ */

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function period(): BelongsTo
    {
        return $this->belongsTo(Period::class);
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function evaluations(): HasMany
    {
        return $this->hasMany(Evaluation::class)
            ->where('is_active', true)->where('is_gradable', true)
            ->orderBy('sort_order')->orderBy('id');
    }

    public function attendanceSessions(): HasMany
    {
        return $this->hasMany(AttendanceSession::class)->orderBy('number');
    }

    /* ---------------------------------------------------------------------
     | Accesores y ámbitos
     | ------------------------------------------------------------------ */

    /** "Base de Datos · 2026-II · IV semestre · Sección Única · Noche" */
    public function getLabelAttribute(): string
    {
        return implode(' · ', [
            $this->course->name,
            $this->period->name,
            $this->semester.' semestre',
            'Sección '.mb_strtolower($this->section),
            $this->turn,
        ]);
    }

    /** "Base de Datos · 2026-II · IV semestre · Sección única · Noche" */
    public function getDocumentLabelAttribute(): string
    {
        return $this->course->name.' · '.$this->period->name.' · '.$this->semester
            .' semestre · Sección '.mb_strtolower($this->section).' · '.$this->turn;
    }

    public function scopeForTeacher(Builder $query, User $teacher): Builder
    {
        return $query->where('teacher_id', $teacher->id);
    }

    public function scopeForPeriod(Builder $query, ?Period $period): Builder
    {
        return $period ? $query->where('period_id', $period->id) : $query;
    }

    public function scopeWithEnrolledCount(Builder $query): Builder
    {
        return $query->withCount([
            'enrollments as enrolled_count' => fn ($q) => $q->where('status', 'matriculado'),
        ]);
    }
}
