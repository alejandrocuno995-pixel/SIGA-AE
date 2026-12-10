<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GradingDeadlineEvent extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['previous_starts_on' => 'date', 'starts_on' => 'date', 'previous_ends_on' => 'date', 'ends_on' => 'date',
            'was_enabled' => 'boolean', 'is_enabled' => 'boolean'];
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function offering(): BelongsTo
    {
        return $this->belongsTo(CourseOffering::class, 'course_offering_id');
    }
}
