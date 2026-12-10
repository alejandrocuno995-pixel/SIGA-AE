<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GradingExtensionRequest extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['base_ends_on' => 'date', 'requested_ends_on' => 'date', 'resolved_at' => 'datetime'];
    }

    public function offering(): BelongsTo
    {
        return $this->belongsTo(CourseOffering::class, 'course_offering_id');
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }
}
