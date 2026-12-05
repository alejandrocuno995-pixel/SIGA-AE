<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Period;
use App\Services\AcademicService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private readonly AcademicService $academic) {}

    /**
     * "Mi información académica": resumen del período vigente.
     */
    public function __invoke(Request $request): View
    {
        $student = $request->user();
        $period = Period::current();

        $enrollments = Enrollment::with([
            'offering.course',
            'offering.period',
            'offering.teacher',
            'offering.evaluations',
            'offering.attendanceSessions',
            'grades',
            'attendanceRecords',
        ])
            ->where('student_id', $student->id)
            ->where('status', Enrollment::STATUS_ENROLLED)
            ->whereHas('offering', fn ($q) => $q->where('period_id', $period?->id))
            ->get();

        $rows = $enrollments->map(fn (Enrollment $enrollment) => [
            'enrollment' => $enrollment,
            'summary' => $this->academic->summary($enrollment),
        ]);

        return view('student.dashboard', [
            'student' => $student,
            'period' => $period,
            'rows' => $rows,
            'totals' => $this->totals($rows),
        ]);
    }

    /**
     * Totales del período: promedio de notas finales, % de faltas y condición.
     *
     * @param  \Illuminate\Support\Collection<int, array<string, mixed>>  $rows
     * @return array<string, mixed>
     */
    private function totals($rows): array
    {
        if ($rows->isEmpty()) {
            return ['average' => null, 'fi_percent' => 0.0, 'condition' => 'Sin matrícula'];
        }

        $finals = $rows->pluck('summary.final')->filter(fn ($value) => $value !== null);
        $fi = $rows->sum(fn ($row) => $row['summary']['attendance']['fi']);
        $total = $rows->sum(fn ($row) => $row['summary']['attendance']['total']);

        $conditions = $rows->pluck('summary.condition');

        $condition = match (true) {
            $conditions->contains(AcademicService::DPI) => AcademicService::DPI,
            $conditions->contains(AcademicService::DESAPROBADO) => AcademicService::DESAPROBADO,
            $conditions->contains(AcademicService::PENDIENTE) => AcademicService::PENDIENTE,
            default => AcademicService::APROBADO,
        };

        return [
            'average' => $finals->isEmpty() ? null : (int) round($finals->avg()),
            'fi_percent' => $total > 0 ? round($fi / $total * 100, 2) : 0.0,
            'condition' => $condition,
        ];
    }
}
