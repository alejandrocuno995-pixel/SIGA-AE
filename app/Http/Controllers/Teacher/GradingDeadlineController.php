<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\CourseOffering;
use App\Services\GradingDeadlineService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class GradingDeadlineController extends Controller
{
    public function extend(Request $request, CourseOffering $offering, GradingDeadlineService $service): RedirectResponse
    {
        $data = $request->validate(['reason' => ['required', 'string', 'min:5', 'max:500']]);
        $service->extendOneDay($offering, $request->user(), $data['reason']);

        return redirect()->route('teacher.evaluations.index', ['curso' => $offering->id])
            ->with('status', 'El plazo se amplió un día. Una ampliación mayor requiere autorización del administrador.');
    }

    public function store(Request $request, CourseOffering $offering, GradingDeadlineService $service): RedirectResponse
    {
        $data = $request->validate(['requested_ends_on' => ['required', 'date_format:Y-m-d'],
            'reason' => ['required', 'string', 'min:5', 'max:500']]);
        $service->requestExtension($offering, $request->user(), $data);

        return redirect()->route('teacher.evaluations.index', ['curso' => $offering->id])
            ->with('status', 'La solicitud se envió al administrador. El plazo se mantiene hasta que sea aprobada.');
    }
}
