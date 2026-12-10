<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Concerns\AuthorizesReports;
use App\Http\Controllers\Controller;
use App\Models\AttendanceRecord;
use App\Models\CourseOffering;
use App\Models\Period;
use App\Services\AcademicService;
use App\Support\XlsxExport;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AttendanceReportController extends Controller
{
    use AuthorizesReports;

    public function __construct(private readonly AcademicService $academic) {}

    /**
     * Reporte de asistencia consolidado por curso.
     */
    public function index(Request $request, ?CourseOffering $offering = null): View
    {
        $options = $this->availableOfferings($request);

        if ($offering) {
            $this->authorizeOffering($request, $offering);
        }

        $selected = $offering
            ?? $options->firstWhere('id', (int) $request->query('curso'))
            ?? $options->first();

        abort_if($selected === null, 404, 'No hay cursos disponibles para generar el reporte.');

        $this->authorizeOffering($request, $selected);

        $report = $this->academic->attendanceReport($selected);

        return view('reports.attendance', [
            'offering' => $selected,
            'options' => $options,
            'rows' => $report['rows'],
            'sessionCount' => $report['sessionCount'],
            'labels' => AttendanceRecord::LABELS,
            'periods' => Period::orderByDesc('name')->get(),
            'maxUnjustifiedPercent' => $this->academic->maxUnjustifiedPercent(),
        ]);
    }

    /**
     * Descarga del reporte en Excel o CSV.
     */
    public function export(Request $request, CourseOffering $offering, string $format)
    {
        $this->authorizeOffering($request, $offering);

        $report = $this->academic->attendanceReport($offering);

        $headings = ['Código', 'Estudiante', 'P', 'T', 'FI', 'FJ', 'Sesiones', '% de FI', 'Situación'];
        $rows = [];

        foreach ($report['rows'] as $row) {
            $attendance = $row['attendance'];

            $rows[] = [
                $row['student']->academic_identifier,
                $row['student']->full_name,
                $attendance['p'],
                $attendance['t'],
                $attendance['fi'],
                $attendance['fj'],
                $attendance['total'],
                $attendance['fi_percent'],
                $attendance['situation'],
            ];
        }

        $baseName = 'asistencia-'.str($offering->course->name.'-'.$offering->period->name)->slug();

        if ($format === 'excel') {
            $path = XlsxExport::build($baseName, $headings, $rows, [16, 30, 8, 8, 8, 8, 10, 12, 14], 'Asistencia');

            return response()
                ->download($path, $baseName.'.xlsx')
                ->deleteFileAfterSend(true);
        }

        return $this->csv($baseName.'.csv', $headings, $rows);
    }

    /**
     * @param  array<int, string>  $headings
     * @param  array<int, array<int, mixed>>  $rows
     */
    private function csv(string $filename, array $headings, array $rows): StreamedResponse
    {
        return response()->streamDownload(function () use ($headings, $rows) {
            $handle = fopen('php://output', 'w');

            fwrite($handle, "\xEF\xBB\xBF"); // BOM para que Excel respete las tildes

            fputcsv($handle, $headings, ';');

            foreach ($rows as $row) {
                fputcsv($handle, $row, ';');
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * @return Collection<int, CourseOffering>
     */
    private function availableOfferings(Request $request)
    {
        return CourseOffering::with(['course', 'period'])
            ->when(! $request->user()->isAdmin(), fn ($q) => $q->where('teacher_id', $request->user()->id))
            ->orderByDesc('period_id')
            ->orderBy('course_id')
            ->get();
    }
}
