<?php

namespace App\Http\Controllers\Coordinator;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CourseController extends Controller
{
    /**
     * Mostrar las unidades didácticas
     * de los programas asignados al coordinador.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $programs = $user->programs()
            ->orderBy('name')
            ->get();

        $programIds = $programs->pluck('id');

        $courses = Course::with('program')
            ->whereIn('program_id', $programIds)
            ->orderBy('name')
            ->get();

        return view(
            'coordinator.courses.index',
            compact('programs', 'courses')
        );
    }

    /**
     * Registrar una nueva unidad didáctica.
     */
    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        $programIds = $user->programs()
            ->pluck('programs.id')
            ->all();

        $validated = $request->validate([
            'program_id' => [
                'required',
                'integer',
                Rule::in($programIds),
            ],

            'name' => [
                'required',
                'string',
                'max:120',
                Rule::unique('courses', 'name')
                    ->where('program_id', $request->input('program_id')),
            ],

            'code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('courses', 'code')
                    ->where('program_id', $request->input('program_id')),
            ],

            'total_hours' => [
                'required',
                'integer',
                'min:1',
                'max:65535',
            ],

            'credits' => [
                'required',
                'integer',
                'min:1',
                'max:255',
            ],
        ]);

        Course::create($validated);

        return redirect()
            ->route('coordinator.courses.index')
            ->with('status', 'La unidad didáctica se registró correctamente.');
    }

    /**
     * Actualizar una unidad didáctica.
     */
    public function update(
        Request $request,
        Course $course
    ): RedirectResponse {

        $user = $request->user();

        $programIds = $user->programs()
            ->pluck('programs.id')
            ->all();

        // Impedir que el coordinador modifique
        // unidades de programas que no tiene asignados.
        abort_unless(
            in_array($course->program_id, $programIds),
            404
        );

        $validated = $request->validate([
            'program_id' => [
                'required',
                'integer',
                Rule::in($programIds),
            ],

            'name' => [
                'required',
                'string',
                'max:120',
                Rule::unique('courses', 'name')
                    ->where('program_id', $request->input('program_id'))
                    ->ignore($course->id),
            ],

            'code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('courses', 'code')
                    ->where('program_id', $request->input('program_id'))
                    ->ignore($course->id),
            ],

            'total_hours' => [
                'required',
                'integer',
                'min:1',
                'max:65535',
            ],

            'credits' => [
                'required',
                'integer',
                'min:1',
                'max:255',
            ],
        ]);

        $course->update($validated);

        return redirect()
            ->route('coordinator.courses.index')
            ->with('status', 'La unidad didáctica se actualizó correctamente.');
    }
}
