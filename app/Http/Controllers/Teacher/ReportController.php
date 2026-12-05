<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Concerns\BuildsReports;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    use BuildsReports;

    /**
     * Centro de reportes del docente (solo sus cursos asignados).
     */
    public function index(Request $request): View
    {
        $teacher = $request->user();
        $filters = $this->reportFilters($request);

        return view('teacher.reports.index', [
            'teacher' => $teacher,
            'filters' => $filters,
            'options' => $this->reportOptions($teacher),
            'rows' => $this->reportRows($filters, $teacher),
        ]);
    }
}
