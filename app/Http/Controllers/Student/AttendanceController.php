<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\AttendanceRecord;
use App\Services\AcademicService;
use App\Services\StudentAcademicRecords;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function __construct(private readonly AcademicService $academic) {}

    /**
     * "Mi asistencia": detalle de las sesiones del curso matriculado.
     */
    public function index(Request $request): View
    {
        $selection = app(StudentAcademicRecords::class)->selection($request);
        $enrollment = $selection['enrollment'];
        if (! $enrollment) {
            return view('student.empty', $selection);
        }

        $records = $enrollment->attendanceRecords->keyBy('attendance_session_id');

        $sessions = $enrollment->offering->attendanceSessions->map(fn ($session) => [
            'session' => $session,
            'status' => $records->get($session->id)?->status,
            'justification' => $records->get($session->id)?->justification,
            'documentNumber' => $records->get($session->id)?->justification_document_number,
        ]);

        return view('student.attendance', $selection + [
            'student' => $request->user(),
            'enrollment' => $enrollment,
            'sessions' => $sessions,
            'summary' => $this->academic->attendance($enrollment),
            'labels' => AttendanceRecord::LABELS,
            'maxUnjustifiedPercent' => $this->academic->maxUnjustifiedPercent(),
        ]);
    }
}
