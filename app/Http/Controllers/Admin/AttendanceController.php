<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AttendanceRecord;
use App\Models\CourseOffering;
use App\Models\Period;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    /**
     * Consolidado de asistencia por curso (solo consulta para el administrador).
     */
    public function index(): View
    {
        $period = Period::current();

        $offerings = CourseOffering::with(['course', 'period', 'teacher'])
            ->withCount(['attendanceSessions', 'enrollments as enrolled_count' => fn ($q) => $q->where('status', 'matriculado')])
            ->forPeriod($period)
            ->get();

        $pending = AttendanceRecord::with(['session.offering.course', 'enrollment.student'])
            ->where('status', 'FI')->whereHas('session.offering', fn ($q) => $q->forPeriod($period))->get();

        return view('admin.attendance.index', compact('offerings', 'period', 'pending'));
    }
}
