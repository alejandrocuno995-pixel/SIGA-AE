<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AttendanceRecord extends Model
{
    public const PRESENT = 'P';

    public const LATE = 'T';

    public const ABSENT_UNJUSTIFIED = 'FI';

    public const ABSENT_JUSTIFIED = 'FJ';

    /** Leyenda usada en las tablas y en el reporte de asistencia. */
    public const LABELS = [
        self::PRESENT => 'Presente',
        self::LATE => 'Tardanza',
        self::ABSENT_UNJUSTIFIED => 'Falta injustificada',
        self::ABSENT_JUSTIFIED => 'Falta justificada',
    ];

    protected $fillable = [
        'attendance_session_id', 'enrollment_id', 'status', 'justification', 'justification_document_number', 'justified_by', 'justified_at', 'justification_attachment_path',
    ];

    protected function casts(): array
    {
        return ['justified_at' => 'datetime'];
    }

    public function session(): BelongsTo
    {
        return $this->belongsTo(AttendanceSession::class, 'attendance_session_id');
    }

    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(Enrollment::class);
    }
}
