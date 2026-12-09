<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\AttendanceRecord;
use App\Services\AcademicService;
use App\Services\StudentAcademicRecords;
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
        $selection = app(StudentAcademicRecords::class)->selection($request);
        $enrollment = $selection['enrollment'];
        if (! $enrollment) {
            return view('student.empty', $selection);
        }

        $summary = $this->academic->summary($enrollment);
        $scores = $enrollment->grades->keyBy('evaluation_id');

        return view('student.grades', $selection + [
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
