<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Program extends Model
{
    protected $fillable = [
        'name',
        'code',
    ];

    public function courses(): HasMany
    {
        return $this->hasMany(Course::class);
    }

    public function coordinators(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }

    public function itineraries(): HasMany
    {
        return $this->hasMany(Itinerary::class);
    }
}
