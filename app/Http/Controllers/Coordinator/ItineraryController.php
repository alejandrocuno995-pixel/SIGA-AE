<?php

namespace App\Http\Controllers\Coordinator;

use App\Http\Controllers\Controller;
use App\Models\Itinerary;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ItineraryController extends Controller
{
    /**
     * Mostrar los itinerarios de los programas asignados
     * al coordinador.
     */
    public function index()
    {
        $user = auth()->user();

        $programs = $user->programs()
            ->with('courses')
            ->orderBy('name')
            ->get();

        $programIds = $programs->pluck('id');

        $itineraries = Itinerary::with(['program', 'course'])
            ->whereIn('program_id', $programIds)
            ->orderBy('program_id')
            ->orderBy('semester')
            ->orderBy('position')
            ->get();

        return view('coordinator.itineraries.index', compact(
            'programs',
            'itineraries'
        ));
    }

    /**
     * Registrar una unidad didáctica en el itinerario.
     */
    public function store(Request $request)
    {
        $programIds = auth()->user()
            ->programs()
            ->pluck('programs.id')
            ->all();

        $validated = $request->validate([
            'program_id' => [
                'required',
                'integer',
                Rule::in($programIds),
            ],
            'course_id' => [
                'required',
                'integer',
                'exists:courses,id',
                Rule::unique('itineraries', 'course_id')
                    ->where(function ($query) use ($request) {
                        $query->where(
                            'program_id',
                            $request->input('program_id')
                        );
                    }),
            ],
            'semester' => [
                'required',
                'string',
                'max:10',
            ],
            'position' => [
                'required',
                'integer',
                'min:1',
                'max:65535',
            ],
        ]);

        $courseBelongsToProgram = \App\Models\Course::where(
            'id',
            $validated['course_id']
        )
            ->where('program_id', $validated['program_id'])
            ->exists();

        if (!$courseBelongsToProgram) {
            return back()
                ->withErrors([
                    'course_id' => 'La unidad didáctica no pertenece al programa seleccionado.',
                ])
                ->withInput();
        }

        Itinerary::create($validated);

        return redirect()
            ->route('coordinator.itineraries.index')
            ->with('success', 'Unidad didáctica agregada al itinerario correctamente.');
    }

    /**
     * Modificar una unidad didáctica del itinerario.
     */
    public function update(Request $request, Itinerary $itinerary)
    {
        $programIds = auth()->user()
            ->programs()
            ->pluck('programs.id')
            ->all();

        // Verificar que el itinerario pertenezca
        // a uno de los programas asignados al coordinador.
        if (!in_array($itinerary->program_id, $programIds)) {
            abort(404);
        }

        $validated = $request->validate([
            'program_id' => [
                'required',
                'integer',
                Rule::in($programIds),
            ],
            'course_id' => [
                'required',
                'integer',
                'exists:courses,id',
                Rule::unique('itineraries', 'course_id')
                    ->where(function ($query) use ($request) {
                        $query->where(
                            'program_id',
                            $request->input('program_id')
                        );
                    })
                    ->ignore($itinerary->id),
            ],
            'semester' => [
                'required',
                'string',
                'max:10',
            ],
            'position' => [
                'required',
                'integer',
                'min:1',
                'max:65535',
            ],
        ]);

        $courseBelongsToProgram = \App\Models\Course::where(
            'id',
            $validated['course_id']
        )
            ->where('program_id', $validated['program_id'])
            ->exists();

        if (!$courseBelongsToProgram) {
            return back()
                ->withErrors([
                    'course_id' => 'La unidad didáctica no pertenece al programa seleccionado.',
                ])
                ->withInput();
        }

        $itinerary->update($validated);

        return redirect()
            ->route('coordinator.itineraries.index')
            ->with('success', 'Itinerario actualizado correctamente.');
    }
}
