<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CourseOffering;
use App\Models\Period;
use Illuminate\View\View;

class EvaluationController extends Controller
{
    /**
     * Consolidado de evaluaciones por curso (solo consulta para el administrador).
     */
    public function index(): View
    {
        $period = Period::current();

        $offerings = CourseOffering::with(['course', 'period', 'teacher', 'evaluations'])
            ->withCount([
                'enrollments as enrolled_count' => fn ($q) => $q->where('status', 'matriculado'),
            ])
            ->forPeriod($period)
            ->get()
            ->map(function (CourseOffering $offering) {
                $registered = \App\Models\Grade::whereHas('evaluation', fn ($q) => $q->where('course_offering_id', $offering->id))
                    ->whereNotNull('score')
                    ->count();

                $expected = $offering->enrolled_count * $offering->evaluations->count();

                $offering->grades_registered = $registered;
                $offering->grades_expected = $expected;
                $offering->grades_progress = $expected > 0 ? round($registered / $expected * 100) : 0;

                return $offering;
            });

        return view('admin.evaluations.index', compact('offerings', 'period'));
    }
}
