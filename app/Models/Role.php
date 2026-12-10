<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Role extends Model
{
    public const ADMIN = 'Administrador';

    public const TEACHER = 'Docente';

    public const STUDENT = 'Estudiante';

    public static function teacherPermissions(): array
    {
        return [Permission::CONSULT_COURSES, Permission::REGISTER_ATTENDANCE,
            Permission::JUSTIFY_ABSENCES, Permission::REGISTER_GRADES, Permission::GENERATE_REPORTS];
    }

    public static function systemNames(): array
    {
        return [self::ADMIN, self::TEACHER, self::STUDENT];
    }

    protected $fillable = ['name', 'slug', 'description'];

    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }

    public function hasPermission(string $slug): bool
    {
        return $this->permissions->pluck('slug')->contains($slug);
    }
}
