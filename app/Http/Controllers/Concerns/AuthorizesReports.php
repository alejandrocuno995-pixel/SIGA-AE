<?php

namespace App\Http\Controllers\Concerns;

use App\Models\CourseOffering;
use App\Models\Enrollment;
use Illuminate\Http\Request;

trait AuthorizesReports
{
    /**
     * El administrador ve todo; el docente solo sus cursos asignados.
     */
    protected function authorizeOffering(Request $request, CourseOffering $offering): void
    {
        $user = $request->user();

        if ($user->isAdmin() || ($user->isTeacher() && (int) $offering->teacher_id === (int) $user->id)) {
            return;
        }

        abort(403, 'No tienes acceso a la información de este curso.');
    }

    /**
     * Además del administrador y el docente del curso, el estudiante puede
     * consultar su propia boleta.
     */
    protected function authorizeEnrollment(Request $request, Enrollment $enrollment): void
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return;
        }

        if ($user->isTeacher() && (int) $enrollment->offering->teacher_id === (int) $user->id) {
            return;
        }

        if ($user->isStudent() && (int) $enrollment->student_id === (int) $user->id) {
            return;
        }

        abort(403, 'No tienes acceso a esta boleta de notas.');
    }
}
