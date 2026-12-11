<?php

namespace App\Http\Controllers\Coordinator;

use App\Http\Controllers\Controller;
use App\Models\CourseOffering;
use App\Models\Enrollment;
use App\Models\Period;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        // Obtener únicamente los programas asignados.
        $programs = $user->programs()
            ->orderBy('name')
            ->get();

        $programIds = $programs->pluck('id');

        $period = Period::current();

        // Consulta limitada a los programas del coordinador.
        $offeringsQuery = CourseOffering::query()
            ->whereHas('course', function ($query) use ($programIds) {
                $query->whereIn('program_id', $programIds);
            })
            ->forPeriod($period);

        // Asignaciones con sus relaciones y matriculados.
        $offerings = (clone $offeringsQuery)
            ->with(['course.program', 'teacher'])
            ->withCount([
                'enrollments as enrolled_count' => function ($query) {
                    $query->where(
                        'status',
                        Enrollment::STATUS_ENROLLED
                    );
                },
            ])
            ->orderBy('id')
            ->get();

        // Estudiantes matriculados en los programas asignados.
        $studentsCount = Enrollment::query()
            ->where('status', Enrollment::STATUS_ENROLLED)
            ->whereHas('offering', function ($query) use ($programIds, $period) {
                $query->whereHas('course', function ($courseQuery) use ($programIds) {
                    $courseQuery->whereIn('program_id', $programIds);
                });

                if ($period) {
                    $query->where('period_id', $period->id);
                }
            })
            ->distinct()
            ->count('student_id');

        // Docentes asignados a las ofertas académicas.
        $teachersCount = (clone $offeringsQuery)
            ->whereNotNull('teacher_id')
            ->distinct()
            ->count('teacher_id');

        return view('coordinator.dashboard', compact(
            'period',
            'programs',
            'offerings',
            'studentsCount',
            'teachersCount'
        ));
    }
}
