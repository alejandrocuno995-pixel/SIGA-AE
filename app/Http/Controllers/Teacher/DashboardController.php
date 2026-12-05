<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\CourseOffering;
use App\Models\Period;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * "Mis cursos": cursos asignados al docente en el período vigente.
     */
    public function __invoke(Request $request): View
    {
        $period = Period::current();

        $offerings = CourseOffering::with(['course.program', 'period', 'teacher'])
            ->withCount([
                'enrollments as enrolled_count' => fn ($q) => $q->where('status', 'matriculado'),
                'attendanceSessions',
            ])
            ->forTeacher($request->user())
            ->forPeriod($period)
            ->get();

        return view('teacher.dashboard', [
            'offerings' => $offerings,
            'period' => $period,
            'teacher' => $request->user(),
        ]);
    }
}
