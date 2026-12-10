<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseOffering;
use App\Models\Enrollment;
use App\Models\GradingDeadlineEvent;
use App\Models\GradingExtensionRequest;
use App\Models\Period;
use App\Models\Program;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AcademicController extends Controller
{
    /**
     * Mostrar la configuración académica.
     */
    public function index(): View
    {
        return view('admin.academic.index', [
            'periods' => Period::withCount('offerings')
                ->orderByDesc('name')
                ->get(),

            'programs' => Program::withCount('courses')
                ->orderBy('name')
                ->get(),

            'courses' => Course::with('program')
                ->withCount('offerings')
                ->orderBy('name')
                ->get(),

            'deadlineRequests' => GradingExtensionRequest::with(['offering.course', 'teacher', 'reviewer'])->latest()->get(),
            'deadlineEvents' => GradingDeadlineEvent::with(['offering.course', 'actor'])->latest('id')->limit(50)->get(),
            'offerings' => CourseOffering::with([
                'course.program',
                'period',
                'teacher',
            ])
                ->withEnrolledCount()
                ->orderByDesc('period_id')
                ->get(),

            'teachers' => User::whereHas(
                'roles',
                fn ($query) => $query->where('slug', 'docente')
            )
                ->orderBy('last_name')
                ->get(),

            'students' => User::whereHas(
                'roles',
                fn ($query) => $query->where('slug', 'estudiante')
            )
                ->orderBy('username')
                ->get(),

            'enrollments' => Enrollment::with([
                'student',
                'offering.course',
            ])
                ->orderByDesc('id')
                ->get(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | PROGRAMAS DE ESTUDIO
    |--------------------------------------------------------------------------
    */

    public function storeProgram(Request $request): RedirectResponse
    {
        $request->merge(['program_code' => strtoupper(trim((string) $request->input('program_code')))]);

        $validated = $request->validate([
            'program_name' => [
                'required',
                'string',
                'max:150',
                Rule::unique('programs', 'name'),
            ],
            'program_code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('programs', 'code'),
            ],
        ], [], [
            'program_name' => 'nombre del programa',
            'program_code' => 'código del programa',
        ]);

        Program::create([
            'name' => trim($validated['program_name']),
            'code' => strtoupper(trim($validated['program_code'])),
        ]);

        return back()->with(
            'status',
            'El programa de estudios se registró correctamente.'
        );
    }

    public function updateProgram(
        Request $request,
        Program $program
    ): RedirectResponse {
        $request->merge(['program_code' => strtoupper(trim((string) $request->input('program_code')))]);

        $validated = $request->validate([
            'program_name' => [
                'required',
                'string',
                'max:150',
                Rule::unique('programs', 'name')->ignore($program->id),
            ],
            'program_code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('programs', 'code')->ignore($program->id),
            ],
        ], [], [
            'program_name' => 'nombre del programa',
            'program_code' => 'código del programa',
        ]);

        $program->update([
            'name' => trim($validated['program_name']),
            'code' => strtoupper(trim($validated['program_code'])),
        ]);

        return back()->with(
            'status',
            'El programa de estudios se actualizó correctamente.'
        );
    }

    public function destroyProgram(Program $program): RedirectResponse
    {
        if ($program->courses()->exists()) {
            return redirect()
                ->to(route('admin.academic.index').'#programas')
                ->with(
                    'program_error',
                    'No se puede eliminar este programa porque tiene unidades didácticas asociadas.'
                );
        }

        $program->delete();

        return back()->with(
            'status',
            'El programa de estudios se eliminó correctamente.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | PERÍODOS ACADÉMICOS
    |--------------------------------------------------------------------------
    */

    public function storePeriod(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:20',
                Rule::unique('periods', 'name'),
            ],
            'starts_on' => ['required', 'date'],
            'ends_on' => ['required', 'date', 'after:starts_on'],
        ], [], [
            'name' => 'nombre del período',
            'starts_on' => 'fecha de inicio',
            'ends_on' => 'fecha de fin',
        ]);

        Period::create($validated + [
            'is_current' => false,
        ]);

        return back()->with(
            'status',
            'El período académico se registró correctamente.'
        );
    }

    public function setCurrentPeriod(Period $period): RedirectResponse
    {
        DB::transaction(function () use ($period) {
            Period::where('id', '!=', $period->id)
                ->update(['is_current' => false]);

            $period->update(['is_current' => true]);
        });

        return back()->with(
            'status',
            "El período vigente ahora es {$period->name}."
        );
    }

    /*
    |--------------------------------------------------------------------------
    | UNIDADES DIDÁCTICAS
    |--------------------------------------------------------------------------
    */

    public function storeCourse(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'program_id' => [
                'required',
                'integer',
                'exists:programs,id',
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
        ], [], [
            'program_id' => 'programa de estudios',
            'name' => 'unidad didáctica',
            'code' => 'código',
            'total_hours' => 'horas totales',
            'credits' => 'créditos',
        ]);

        Course::create($validated);

        return back()->with(
            'status',
            'La unidad didáctica se registró correctamente.'
        );
    }

    public function updateCourse(
        Request $request,
        Course $course
    ): RedirectResponse {
        $validated = $request->validate([
            'program_id' => [
                'required',
                'integer',
                'exists:programs,id',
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
        ], [], [
            'program_id' => 'programa de estudios',
            'name' => 'unidad didáctica',
            'code' => 'código',
            'total_hours' => 'horas totales',
            'credits' => 'créditos',
        ]);

        $course->update($validated);

        return back()->with(
            'status',
            'La unidad didáctica se actualizó correctamente.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | APERTURA DE CURSOS
    |--------------------------------------------------------------------------
    */

    public function storeOffering(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'course_id' => ['required', 'integer', 'exists:courses,id'],
            'period_id' => ['required', 'integer', 'exists:periods,id'],
            'teacher_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->where(function ($query) {
                    $query->whereExists(function ($subquery) {
                        $subquery->selectRaw('1')
                            ->from('role_user')
                            ->join('roles', 'roles.id', '=', 'role_user.role_id')
                            ->whereColumn('role_user.user_id', 'users.id')
                            ->where('roles.slug', 'docente');
                    });
                }),
            ],
            'semester' => ['required', 'string', 'max:20'],
            'section' => ['required', 'string', 'max:30'],
            'turn' => ['required', 'string', 'max:30'],
        ], [], [
            'course_id' => 'unidad didáctica',
            'period_id' => 'período',
            'teacher_id' => 'docente',
            'semester' => 'semestre',
            'section' => 'sección',
            'turn' => 'turno',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->to(route('admin.academic.index').'#apertura-cursos')
                ->with('apertura_error', $validator->errors()->first())
                ->withInput();
        }

        $validated = $validator->validated();
        $validated['section'] = trim($validated['section']);

        $exists = CourseOffering::where('course_id', $validated['course_id'])
            ->where('period_id', $validated['period_id'])
            ->where('section', $validated['section'])
            ->exists();

        if ($exists) {
            return redirect()
                ->to(route('admin.academic.index').'#apertura-cursos')
                ->with(
                    'apertura_error',
                    'Ese curso ya tiene una sección con el mismo nombre en el período seleccionado.'
                )
                ->withInput();
        }

        DB::transaction(function () use ($validated) {
            $offering = CourseOffering::create($validated);

            foreach ([
                ['Parcial 1', 30, 1],
                ['Parcial 2', 40, 2],
                ['Final', 30, 3],
            ] as [$name, $weight, $order]) {
                $offering->evaluations()->create([
                    'name' => $name,
                    'weight' => $weight,
                    'sort_order' => $order,
                ]);
            }
        });

        return redirect()
            ->to(route('admin.academic.index').'#apertura-cursos')
            ->with('apertura_status', 'El curso se aperturó correctamente.');
    }

    public function updateOffering(
        Request $request,
        CourseOffering $offering
    ): RedirectResponse {
        $validator = Validator::make($request->all(), [
            'course_id' => ['required', 'integer', 'exists:courses,id'],
            'period_id' => ['required', 'integer', 'exists:periods,id'],
            'teacher_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->where(function ($query) {
                    $query->whereExists(function ($subquery) {
                        $subquery->selectRaw('1')
                            ->from('role_user')
                            ->join('roles', 'roles.id', '=', 'role_user.role_id')
                            ->whereColumn('role_user.user_id', 'users.id')
                            ->where('roles.slug', 'docente');
                    });
                }),
            ],
            'semester' => ['required', 'string', 'max:20'],
            'section' => ['required', 'string', 'max:30'],
            'turn' => ['required', 'string', 'max:30'],
        ], [], [
            'course_id' => 'unidad didáctica',
            'period_id' => 'período',
            'teacher_id' => 'docente',
            'semester' => 'semestre',
            'section' => 'sección',
            'turn' => 'turno',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->to(route('admin.academic.index').'#cursos-abiertos')
                ->with('offering_error', $validator->errors()->first());
        }

        $data = $validator->validated();
        $data['section'] = trim($data['section']);

        if ($offering->enrollments()->exists() && (
            (int) $data['course_id'] !== (int) $offering->course_id ||
            (int) $data['period_id'] !== (int) $offering->period_id ||
            $data['section'] !== $offering->section
        )) {
            return redirect()
                ->to(route('admin.academic.index').'#cursos-abiertos')
                ->with(
                    'offering_error',
                    'Este curso tiene estudiantes matriculados. No se puede cambiar la unidad didáctica, el período ni la sección. Puedes cambiar el docente, semestre o turno.'
                );
        }

        $duplicate = CourseOffering::where('course_id', $data['course_id'])
            ->where('period_id', $data['period_id'])
            ->where('section', $data['section'])
            ->where('id', '!=', $offering->id)
            ->exists();

        if ($duplicate) {
            return redirect()
                ->to(route('admin.academic.index').'#cursos-abiertos')
                ->with(
                    'offering_error',
                    'Ya existe una apertura de esa unidad didáctica con la misma sección en el período seleccionado.'
                );
        }

        $offering->update($data);

        return redirect()
            ->to(route('admin.academic.index').'#cursos-abiertos')
            ->with(
                'offering_status',
                'Los datos del curso abierto se actualizaron correctamente.'
            );
    }

    /**
     * Eliminar curso abierto solamente si no tiene matrículas.
     * Se ejecuta dentro de una transacción para proteger la integridad.
     */
    public function destroyOffering(
        CourseOffering $offering
    ): RedirectResponse {
        try {
            DB::transaction(function () use ($offering) {

                // Bloquear el registro durante la operación.
                $offering = CourseOffering::whereKey($offering->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Proteger todas las matrículas, cualquiera sea su estado.
                if ($offering->enrollments()->exists()) {
                    throw new \RuntimeException(
                        'Este curso abierto tiene matrículas asociadas.'
                    );
                }

                // No eliminar si existen sesiones de asistencia.
                if ($offering->attendanceSessions()->exists()) {
                    throw new \RuntimeException(
                        'Este curso tiene sesiones de asistencia y no puede eliminarse.'
                    );
                }

                // Eliminar evaluaciones predeterminadas sin matrículas.
                $offering->evaluations()->delete();

                $offering->delete();
            });

        } catch (\RuntimeException $exception) {
            return redirect()
                ->to(route('admin.academic.index').'#cursos-abiertos')
                ->with('offering_error', $exception->getMessage());
        }

        return redirect()
            ->to(route('admin.academic.index').'#cursos-abiertos')
            ->with(
                'offering_status',
                'El curso abierto se eliminó correctamente.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | MATRÍCULAS
    |--------------------------------------------------------------------------
    */

    public function storeEnrollment(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'course_offering_id' => [
                'required',
                'integer',
                'exists:course_offerings,id',
            ],
            'student_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->where(function ($query) {
                    $query->whereExists(function ($subquery) {
                        $subquery->selectRaw('1')
                            ->from('role_user')
                            ->join('roles', 'roles.id', '=', 'role_user.role_id')
                            ->whereColumn('role_user.user_id', 'users.id')
                            ->where('roles.slug', 'estudiante');
                    });
                }),
            ],
        ], [], [
            'course_offering_id' => 'curso',
            'student_id' => 'estudiante',
        ]);

        DB::transaction(function () use ($validated) {
            $offering = CourseOffering::whereKey($validated['course_offering_id'])->lockForUpdate()->firstOrFail();
            if ($offering->enrollments()->where('student_id', $validated['student_id'])->exists()) {
                throw ValidationException::withMessages(['enrollment' => 'El estudiante ya tiene una matrícula en ese curso.']);
            }
            $offering->enrollments()->create(['student_id' => $validated['student_id'], 'status' => Enrollment::STATUS_ENROLLED]);
        });

        return redirect('/admin/configuracion#matriculas')
            ->with(
                'enrollment_status',
                'El estudiante se matriculó correctamente.'
            );
    }

    public function updateEnrollment(
        Request $request,
        Enrollment $enrollment
    ): RedirectResponse {
        $validated = $request->validate([
            'course_offering_id' => [
                'required',
                'integer',
                'exists:course_offerings,id',
            ],
            'student_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->where(function ($query) {
                    $query->whereExists(function ($subquery) {
                        $subquery->selectRaw('1')
                            ->from('role_user')
                            ->join('roles', 'roles.id', '=', 'role_user.role_id')
                            ->whereColumn('role_user.user_id', 'users.id')
                            ->where('roles.slug', 'estudiante');
                    });
                }),
            ],
        ], [], [
            'course_offering_id' => 'curso',
            'student_id' => 'estudiante',
        ]);

        DB::transaction(function () use ($enrollment, $validated) {
            $locked = Enrollment::whereKey($enrollment->id)->lockForUpdate()->firstOrFail();
            $changed = (int) $locked->student_id !== (int) $validated['student_id']
                || (int) $locked->course_offering_id !== (int) $validated['course_offering_id'];

            if ($changed && ($locked->grades()->exists() || $locked->attendanceRecords()->exists())) {
                throw ValidationException::withMessages([
                    'enrollment' => 'La matrícula tiene notas o asistencias registradas. No se puede cambiar el estudiante ni el curso.',
                ]);
            }

            if (Enrollment::where('course_offering_id', $validated['course_offering_id'])
                ->where('student_id', $validated['student_id'])->whereKeyNot($locked->id)->exists()) {
                throw ValidationException::withMessages([
                    'enrollment' => 'El estudiante ya está matriculado en ese curso.',
                ]);
            }

            $locked->update($validated);
        });

        return redirect('/admin/configuracion#matriculas')
            ->with(
                'enrollment_status',
                'La matrícula se actualizó correctamente.'
            );
    }

    public function destroyEnrollment(
        Enrollment $enrollment
    ): RedirectResponse {
        $enrollment->update(['status' => 'retirado']);

        return redirect('/admin/configuracion#matriculas')
            ->with(
                'enrollment_status',
                'La matrícula se retiró correctamente.'
            );
    }
}
