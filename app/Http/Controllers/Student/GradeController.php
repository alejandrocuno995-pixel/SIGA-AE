<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\AttendanceRecord;
use App\Models\Enrollment;
use App\Services\AcademicService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GradeController extends Controller
{
    public function __construct(private readonly AcademicService $academic) {}

    /**
     * "Mis notas": evaluaciones, promedios y condición del curso.
     */
    public function index(Request $request): View
    {
        $enrollment = $request->user()->currentEnrollments()
            ->with([
                'offering.course',
                'offering.period',
                'offering.teacher',
                'offering.evaluations',
                'offering.attendanceSessions',
                'grades',
                'attendanceRecords',
            ])
            ->first();

        abort_if($enrollment === null, 404);

        $summary = $this->academic->summary($enrollment);
        $scores = $enrollment->grades->keyBy('evaluation_id');

        return view('student.grades', [
            'student' => $request->user(),
            'enrollment' => $enrollment,
            'evaluations' => $enrollment->offering->evaluations,
            'scores' => $scores,
            'summary' => $summary,
            'passingGrade' => $this->academic->passingGrade(),
            'maxUnjustifiedPercent' => $this->academic->maxUnjustifiedPercent(),
            'labels' => AttendanceRecord::LABELS,
        ]);
    }
}
