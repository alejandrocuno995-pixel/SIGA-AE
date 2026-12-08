<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Enrollment extends Model
{
    public const STATUS_ENROLLED = 'matriculado';

    // La tabla real de la base de datos es "enrollments".
    // Laravel la detecta automáticamente; no declarar "matriculas".

    protected $fillable = [
        'course_offering_id',
        'student_id',
        'status',
    ];

    public function offering(): BelongsTo
    {
        return $this->belongsTo(
            CourseOffering::class,
            'course_offering_id'
        );
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'student_id'
        );
    }

    public function grades(): HasMany
    {
        return $this->hasMany(Grade::class, 'enrollment_id');
    }

    public function attendanceRecords(): HasMany
    {
        return $this->hasMany(AttendanceRecord::class, 'enrollment_id');
    }
}
