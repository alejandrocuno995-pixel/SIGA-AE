<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Concerns\AuthorizesReports;
use App\Http\Controllers\Controller;
use App\Models\CourseOffering;
use App\Services\AcademicService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActaController extends Controller
{
    use AuthorizesReports;

    public function __construct(private readonly AcademicService $academic) {}

    /**
     * Vista previa del acta consolidada antes de descargar el PDF.
     */
    public function show(Request $request, CourseOffering $offering): View
    {
        $this->authorizeOffering($request, $offering);

        $summary = $this->academic->offeringSummary($offering->load(['course.program', 'period', 'teacher']));

        return view('reports.acta-preview', [
            'offering' => $offering,
            'rows' => $summary['rows'],
            'counts' => $summary['counts'],
        ]);
    }

    /**
     * Documento oficial: acta consolidada de evaluación (PDF).
     */
    public function pdf(Request $request, CourseOffering $offering)
    {
        $this->authorizeOffering($request, $offering);

        $summary = $this->academic->offeringSummary($offering);

        $pdf = Pdf::loadView('documents.acta', [
            'offering' => $offering,
            'rows' => $summary['rows'],
            'counts' => $summary['counts'],
            'evaluations' => $offering->evaluations,
            'issuedAt' => now(),
        ])->setPaper('a4', 'portrait');

        $filename = 'acta-'.str($offering->course->name.'-'.$offering->period->name.'-'.$offering->section)->slug().'.pdf';

        return $pdf->download($filename);
    }
}
