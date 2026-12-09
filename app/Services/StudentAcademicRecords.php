<?php

namespace App\Services;

use App\Models\Period;
use Illuminate\Http\Request;

class StudentAcademicRecords
{
    public function selection(Request $request): array
    {
        // Always query the authenticated student's records, including retired enrollments.
        $all = $request->user()->enrollments()->with([
            'offering.course.program', 'offering.period', 'offering.teacher',
            'offering.evaluations', 'offering.attendanceSessions', 'grades', 'attendanceRecords',
        ])->get()->sortByDesc(fn ($item) => $item->offering->period->name)->values();
        $periods = $all->map(fn ($item) => $item->offering->period)->unique('id')->values();
        $periodId = $request->query('periodo', Period::current()?->id ?? $periods->first()?->id);
        if ($request->has('periodo')) {
            abort_unless($periods->contains('id', (int) $periodId), 404);
        }
        $enrollments = $all->filter(fn ($item) => $item->offering->period_id === (int) $periodId)->values();
        $enrollment = $enrollments->first();
        if ($request->has('matricula')) {
            $enrollment = $enrollments->firstWhere('id', (int) $request->query('matricula'));
            abort_unless($enrollment, 404);
        }

        return compact('periods', 'periodId', 'enrollments', 'enrollment');
    }
}
