<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\AttendanceRecord;
use App\Models\Enrollment;
use App\Services\AcademicService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportCardController extends Controller
{
    public function __construct(private readonly AcademicService $academic) {}

    /**
     * "Mi boleta": vista previa del documento oficial de notas.
     */
    public function show(Request $request): View
    {
        $student = $request->user();

        $enrollments = $student->currentEnrollments()
            ->with([
                'offering.course',
                'offering.period',
                'offering.evaluations',
                'offering.attendanceSessions',
                'grades',
                'attendanceRecords',
            ])
            ->get();

        abort_if($enrollments->isEmpty(), 404);

        $period = $enrollments->first()->offering->period;

        $rows = $enrollments->map(fn (Enrollment $enrollment) => [
            'enrollment' => $enrollment,
            'summary' => $this->academic->summary($enrollment),
        ]);

        return view('student.report-card', [
            'student' => $student,
            'period' => $period,
            'rows' => $rows,
            'labels' => AttendanceRecord::LABELS,
        ]);
    }
}
