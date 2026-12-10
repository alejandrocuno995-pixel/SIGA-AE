<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GradingExtensionRequest;
use App\Services\GradingDeadlineService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GradingDeadlineRequestController extends Controller
{
    public function update(Request $request, GradingExtensionRequest $extensionRequest, GradingDeadlineService $service): RedirectResponse
    {
        $data = $request->validate(['decision' => ['required', Rule::in(['aprobar', 'rechazar'])],
            'admin_comment' => ['required', 'string', 'min:5', 'max:500']]);
        $service->resolve($extensionRequest, $request->user(), $data['decision'] === 'aprobar', $data['admin_comment']);

        return redirect()->to(route('admin.academic.index').'#solicitudes-plazo')
            ->with('status', 'La solicitud se atendió correctamente.');
    }
}
