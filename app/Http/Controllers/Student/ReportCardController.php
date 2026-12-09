<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Services\AcademicService;
use App\Services\StudentAcademicRecords;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReportCardController extends Controller
{
    public function __construct(private readonly AcademicService $academic) {}

    private function data(Request $request): array
    {
        $selection = app(StudentAcademicRecords::class)->selection($request);
        $rows = $selection['enrollments']->map(fn (Enrollment $enrollment) => [
            'enrollment' => $enrollment, 'summary' => $this->academic->summary($enrollment),
        ]);

        return $selection + ['student' => $request->user(), 'rows' => $rows,
            'period' => $selection['periods']->firstWhere('id', (int) $selection['periodId']), 'issuedAt' => now()];
    }

    public function show(Request $request)
    {
        return view('student.report-card', $this->data($request));
    }

    public function pdf(Request $request)
    {
        $data = $this->data($request);
        abort_if($data['rows']->isEmpty(), 404, 'No hay matrículas para emitir la boleta.');

        return Pdf::loadView('documents.boleta-periodo', $data)->setPaper('a4', 'portrait')
            ->download('boleta-'.$request->user()->username.'-'.$data['period']->name.'.pdf');
    }
}
