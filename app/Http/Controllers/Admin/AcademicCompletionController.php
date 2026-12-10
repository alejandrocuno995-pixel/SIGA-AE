<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CourseOffering;
use App\Models\Enrollment;
use App\Models\User;
use App\Services\GradingDeadlineService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AcademicCompletionController extends Controller
{
    public function grading(Request $request, CourseOffering $offering, GradingDeadlineService $service)
    {
        $data = $request->validate([
            'reason' => ['required', 'string', 'min:5', 'max:500'],
            'grading_enabled' => ['required', 'boolean'],
            'grading_starts_on' => ['nullable', 'required_with:grading_ends_on', 'date_format:Y-m-d'],
            'grading_ends_on' => ['nullable', 'required_with:grading_starts_on', 'date_format:Y-m-d', 'after_or_equal:grading_starts_on'],
        ]);
        $reason = $data['reason'];
        unset($data['reason']);
        $service->configure($offering, $request->user(), $data, $reason);

        return redirect()->to(route('admin.academic.index').'#plazos-notas')->with('status', 'El plazo de notas se actualizó correctamente.');
    }

    public function enroll(Request $request)
    {
        $data = $request->validate([
            'course_offering_id' => ['required', 'integer', 'exists:course_offerings,id'],
            'student_ids' => ['required', 'array', 'min:1', 'max:500'],
            'student_ids.*' => ['required', 'integer', 'distinct', 'exists:users,id'],
        ]);
        $count = DB::transaction(function () use ($data) {
            $offering = CourseOffering::whereKey($data['course_offering_id'])->lockForUpdate()->firstOrFail();
            $students = User::whereIn('id', $data['student_ids'])->where('status', User::STATUS_ACTIVE)
                ->whereHas('roles', fn ($q) => $q->where('slug', 'estudiante'))->pluck('id');
            if ($students->count() !== count($data['student_ids'])) {
                throw ValidationException::withMessages(['student_ids' => 'Selecciona únicamente estudiantes activos.']);
            }
            if ($offering->enrollments()->whereIn('student_id', $data['student_ids'])->exists()) {
                throw ValidationException::withMessages(['student_ids' => 'Hay estudiantes con matrícula previa en este curso. No se registró ninguna matrícula; revisa la selección.']);
            }
            foreach ($students as $id) {
                $offering->enrollments()->create(['student_id' => $id, 'status' => Enrollment::STATUS_ENROLLED]);
            }

            return $students->count();
        });

        return redirect()->to(route('admin.academic.index').'#matriculas')->with('status', "Se registraron {$count} matrículas correctamente.");
    }
}
