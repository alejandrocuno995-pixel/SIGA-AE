<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Permission extends Model
{
    /** Permisos usados en la pantalla "Roles y permisos". */
    public const CONSULT_COURSES = 'cursos.consultar';

    public const REGISTER_ATTENDANCE = 'asistencia.registrar';

    public const JUSTIFY_ABSENCES = 'faltas.justificar';

    public const REGISTER_GRADES = 'notas.registrar';

    public const GENERATE_REPORTS = 'reportes.generar';

    public const MANAGE_USERS = 'usuarios.administrar';

    protected $fillable = ['name', 'slug', 'description', 'sort_order'];

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class);
    }
}
