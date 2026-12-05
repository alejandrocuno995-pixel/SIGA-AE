<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Concerns\AuthorizesReports;
use App\Http\Controllers\Controller;
use App\Models\AttendanceRecord;
use App\Models\Enrollment;
use App\Services\AcademicService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class BoletaController extends Controller
{
    use AuthorizesReports;

    public function __construct(private readonly AcademicService $academic) {}

    /**
     * Documento oficial: boleta individual de notas (PDF).
     */
    public function pdf(Request $request, Enrollment $enrollment)
    {
        $this->authorizeEnrollment($request, $enrollment);

        $enrollment->load([
            'student',
            'offering.course',
            'offering.period',
            'offering.evaluations',
            'offering.attendanceSessions',
            'grades',
            'attendanceRecords',
        ]);

        $summary = $this->academic->summary($enrollment);

        $pdf = Pdf::loadView('documents.boleta', [
            'student' => $enrollment->student,
            'enrollment' => $enrollment,
            'offering' => $enrollment->offering,
            'evaluations' => $enrollment->offering->evaluations,
            'scores' => $enrollment->grades->keyBy('evaluation_id'),
            'summary' => $summary,
            'labels' => AttendanceRecord::LABELS,
            'issuedAt' => now(),
        ])->setPaper('a4', 'portrait');

        $filename = 'boleta-'.$enrollment->student->username.'.pdf';

        return $pdf->download($filename);
    }
}
