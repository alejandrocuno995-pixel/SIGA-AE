<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CourseOffering;
use App\Models\Enrollment;
use App\Models\Period;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Panel principal del administrador.
     */
    public function __invoke(): View
    {
        $period = Period::current();

        $studentsCount = Enrollment::where('status', Enrollment::STATUS_ENROLLED)
            ->when($period, fn ($query) => $query->whereHas(
                'offering',
                fn ($q) => $q->where('period_id', $period->id)
            ))
            ->count();

        $coursesCount = CourseOffering::forPeriod($period)->count();

        $teachersCount = User::whereHas('roles', fn ($query) => $query->where('slug', 'docente'))
            ->where('status', User::STATUS_ACTIVE)
            ->count();

        return view('admin.dashboard', compact('period', 'studentsCount', 'coursesCount', 'teachersCount'));
    }
}
