<?php

namespace App\Services;

use App\Models\CourseOffering;
use App\Models\GradingExtensionRequest;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class GradingDeadlineService
{
    private function record(CourseOffering $offering, User $actor, string $action, array $data, string $reason): void
    {
        $before = ['previous_starts_on' => $offering->grading_starts_on, 'previous_ends_on' => $offering->grading_ends_on,
            'was_enabled' => $offering->grading_enabled];
        $offering->update($data);
        $offering->gradingDeadlineEvents()->create($before + ['user_id' => $actor->id, 'action' => $action,
            'starts_on' => $offering->grading_starts_on, 'ends_on' => $offering->grading_ends_on,
            'is_enabled' => $offering->grading_enabled, 'reason' => $reason]);
    }

    public function configure(CourseOffering $offering, User $actor, array $data, string $reason): void
    {
        abort_unless($actor->isAdmin(), 403);
        DB::transaction(function () use ($offering, $actor, $data, $reason) {
            $locked = CourseOffering::whereKey($offering->id)->lockForUpdate()->firstOrFail();
            $data['grading_admin_ends_on'] = $data['grading_ends_on'] ?? null;
            $data['grading_teacher_extended_at'] = null;
            $this->record($locked, $actor, 'Configuración administrativa', $data, $reason);
            $locked->gradingExtensionRequests()->where('status', 'pendiente')->update([
                'status' => 'cancelada', 'resolved_by' => $actor->id, 'resolved_at' => now(),
                'admin_comment' => 'El administrador estableció un nuevo plazo para el curso.',
            ]);
        });
    }

    public function extendOneDay(CourseOffering $offering, User $actor, string $reason): void
    {
        DB::transaction(function () use ($offering, $actor, $reason) {
            $locked = CourseOffering::whereKey($offering->id)->lockForUpdate()->firstOrFail();
            abort_unless($actor->isTeacher() && $locked->teacher_id === $actor->id, 403);
            if (! $locked->canTeacherExtend()) {
                throw ValidationException::withMessages(['grading' => 'No está disponible el día adicional. Solicita una ampliación al administrador.']);
            }
            $this->record($locked, $actor, 'Ampliación docente de un día', [
                'grading_ends_on' => $locked->grading_admin_ends_on->copy()->addDay(),
                'grading_teacher_extended_at' => now(),
            ], $reason);
        });
    }

    public function requestExtension(CourseOffering $offering, User $actor, array $data): void
    {
        DB::transaction(function () use ($offering, $actor, $data) {
            $locked = CourseOffering::whereKey($offering->id)->lockForUpdate()->firstOrFail();
            abort_unless($actor->isTeacher() && $locked->teacher_id === $actor->id, 403);
            if (! $locked->grading_ends_on || ! $locked->grading_admin_ends_on) {
                throw ValidationException::withMessages(['grading' => 'El administrador debe establecer primero una fecha límite.']);
            }
            $date = Carbon::parse($data['requested_ends_on']);
            if ($date->lte($locked->grading_admin_ends_on->copy()->addDay()) || $date->lte($locked->grading_ends_on) || $date->lt(today())) {
                throw ValidationException::withMessages(['requested_ends_on' => 'Solicita una fecha futura al plazo vigente y mayor al día adicional autorizado.']);
            }
            if ($locked->gradingExtensionRequests()->where('status', 'pendiente')->exists()) {
                throw ValidationException::withMessages(['grading' => 'Este curso ya tiene una solicitud pendiente.']);
            }
            $locked->gradingExtensionRequests()->create(['teacher_id' => $actor->id,
                'base_ends_on' => $locked->grading_ends_on, 'requested_ends_on' => $date,
                'reason' => $data['reason'], 'status' => 'pendiente']);
        });
    }

    public function resolve(GradingExtensionRequest $request, User $actor, bool $approve, string $comment): void
    {
        abort_unless($actor->isAdmin(), 403);
        DB::transaction(function () use ($request, $actor, $approve, $comment) {
            $offering = CourseOffering::whereKey($request->course_offering_id)->lockForUpdate()->firstOrFail();
            $locked = GradingExtensionRequest::whereKey($request->id)->lockForUpdate()->firstOrFail();
            if ($locked->status !== 'pendiente') {
                throw ValidationException::withMessages(['grading' => 'La solicitud ya fue atendida.']);
            }
            if ($approve) {
                if ($offering->teacher_id !== $locked->teacher_id || ! $offering->grading_ends_on
                    || $locked->requested_ends_on->lte($offering->grading_ends_on) || $locked->requested_ends_on->lt(today())) {
                    throw ValidationException::withMessages(['grading' => 'La solicitud ya no es aplicable al curso. Recházala y establece un plazo actualizado.']);
                }
                $this->record($offering, $actor, 'Solicitud de ampliación aprobada', [
                    'grading_ends_on' => $locked->requested_ends_on, 'grading_admin_ends_on' => $locked->requested_ends_on,
                    'grading_enabled' => true, 'grading_teacher_extended_at' => null,
                ], $comment);
            }
            $locked->update(['status' => $approve ? 'aprobada' : 'rechazada', 'resolved_by' => $actor->id,
                'resolved_at' => now(), 'admin_comment' => $comment]);
        });
    }
}
