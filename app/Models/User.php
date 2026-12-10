<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const STATUS_ACTIVE = 'activo';

    public const STATUS_BLOCKED = 'bloqueado';

    protected $fillable = [
        'username',
        'academic_code',
        'first_name',
        'last_name',
        'email',
        'password',
        'status',
        'must_change_password',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'must_change_password' => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }

    /* ---------------------------------------------------------------------
     | Relaciones
     | ------------------------------------------------------------------ */

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class);
    }

    /** Matrículas del estudiante. */
    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class, 'student_id');
    }

    /** Matrículas vigentes del estudiante en el período actual. */
    public function currentEnrollments(): HasMany
    {
        return $this->enrollments()
            ->where('status', Enrollment::STATUS_ENROLLED)
            ->whereHas('offering', fn ($query) => $query->where('period_id', Period::current()?->id));
    }

    /** Cursos que dicta el docente. */
    public function taughtOfferings(): HasMany
    {
        return $this->hasMany(CourseOffering::class, 'teacher_id');
    }

    /* ---------------------------------------------------------------------
     | Accesores
     | ------------------------------------------------------------------ */

    public function getFullNameAttribute(): string
    {
        return trim($this->first_name.' '.$this->last_name);
    }

    public function getAcademicIdentifierAttribute(): string
    {
        return $this->academic_code ?? 'Sin código';
    }

    /** Nombre del rol principal (Administrador, Docente o Estudiante). */
    public function getRoleNameAttribute(): ?string
    {
        return $this->roles->first()?->name;
    }

    /* ---------------------------------------------------------------------
     | Autorización
     | ------------------------------------------------------------------ */

    public function hasRole(string ...$roles): bool
    {
        return $this->roles->pluck('name')->intersect($roles)->isNotEmpty();
    }

    public function isAdmin(): bool
    {
        return $this->hasRole(Role::ADMIN);
    }

    public function isTeacher(): bool
    {
        return $this->hasRole(Role::TEACHER);
    }

    public function isStudent(): bool
    {
        return $this->hasRole(Role::STUDENT);
    }

    /**
     * El administrador conserva acceso total. El docente utiliza únicamente
     * los permisos académicos de su perfil; el estudiante accede a consultas propias.
     */
    public function hasPermission(string $slug): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        if (! $this->isTeacher() || ! in_array($slug, Role::teacherPermissions(), true)) {
            return false;
        }

        return $this->roles->where('name', Role::TEACHER)
            ->flatMap->permissions
            ->pluck('slug')
            ->contains($slug);
    }

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    /** Ruta de inicio según el rol del usuario. */
    public function homeRoute(): string
    {
        return match (true) {
            $this->isAdmin() => 'admin.dashboard',
            $this->isTeacher() => 'teacher.courses.index',
            $this->isStudent() => 'student.dashboard',
            default => 'login',
        };
    }
}
