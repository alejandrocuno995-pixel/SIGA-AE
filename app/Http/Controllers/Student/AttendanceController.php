<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\AttendanceRecord;
use App\Models\Enrollment;
use App\Services\AcademicService;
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
        $enrollment = $this->enrollment($request);

        abort_if($enrollment === null, 404);

        $enrollment->load(['offering.course', 'offering.period', 'offering.attendanceSessions', 'attendanceRecords']);

        $records = $enrollment->attendanceRecords->keyBy('attendance_session_id');

        $sessions = $enrollment->offering->attendanceSessions->map(fn ($session) => [
            'session' => $session,
            'status' => $records->get($session->id)?->status,
            'justification' => $records->get($session->id)?->justification,
        ]);

        return view('student.attendance', [
            'student' => $request->user(),
            'enrollment' => $enrollment,
            'sessions' => $sessions,
            'summary' => $this->academic->attendance($enrollment),
            'labels' => AttendanceRecord::LABELS,
            'maxUnjustifiedPercent' => $this->academic->maxUnjustifiedPercent(),
        ]);
    }

    private function enrollment(Request $request): ?Enrollment
    {
        return $request->user()->currentEnrollments()
            ->with('offering')
            ->first();
    }
}
