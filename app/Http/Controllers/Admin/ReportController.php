<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\BuildsReports;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    use BuildsReports;

    /**
     * Centro de reportes del administrador.
     */
    public function index(Request $request): View
    {
        $filters = $this->reportFilters($request);

        return view('admin.reports.index', [
            'filters' => $filters,
            'options' => $this->reportOptions(),
            'rows' => $this->reportRows($filters),
        ]);
    }
}
