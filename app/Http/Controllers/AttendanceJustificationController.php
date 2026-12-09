<?php

namespace App\Http\Controllers;

use App\Models\AttendanceRecord;
use App\Models\CourseOffering;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class AttendanceJustificationController extends Controller
{
    public function __invoke(Request $request, AttendanceRecord $record)
    {
        $offering = $record->session->offering;
        $admin = $request->user()->hasRole('Administrador');
        abort_unless($admin || $offering->teacher_id === $request->user()->id, 403);
        $data = $request->validate([
            'justification' => ['required', 'string', 'max:255'],
            'justification_document_number' => ['required', 'string', 'max:80'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ], [], ['justification' => 'motivo', 'justification_document_number' => 'número de documento']);
        unset($data['attachment']);
        $filePath = null;
        try {
            DB::transaction(function () use ($data, $request, $record, $offering, &$filePath) {
                CourseOffering::whereKey($offering->id)->lockForUpdate()->firstOrFail();
                $locked = AttendanceRecord::whereKey($record->id)->lockForUpdate()->firstOrFail();
                if ($locked->status !== AttendanceRecord::ABSENT_UNJUSTIFIED) {
                    throw ValidationException::withMessages(['justification' => 'Solo se pueden justificar faltas injustificadas.']);
                }
                if ($request->hasFile('attachment')) {
                    $filePath = $request->file('attachment')->store('justifications', 'local');
                    $data['justification_attachment_path'] = $filePath;
                }
                $locked->update($data + ['status' => AttendanceRecord::ABSENT_JUSTIFIED,
                    'justified_by' => $request->user()->id, 'justified_at' => now()]);
            });

        } catch (\Throwable $exception) {
            if ($filePath) {
                Storage::disk('local')->delete($filePath);
            }
            throw $exception;
        }

        return redirect()->route($admin ? 'admin.attendance.index' : 'teacher.attendance.index',
            $admin ? [] : ['curso' => $offering->id, 'sesion' => $record->attendance_session_id])
            ->with('status', 'La falta se justificó correctamente.');
    }

    public function download(Request $request, AttendanceRecord $record)
    {
        $user = $request->user();
        $offering = $record->session->offering;
        abort_unless($user->isAdmin() || ($user->isTeacher() && (int) $offering->teacher_id === (int) $user->id && $user->hasPermission('cursos.consultar'))
            || ($user->isStudent() && (int) $record->enrollment->student_id === (int) $user->id), 403);
        abort_unless($record->justification_attachment_path && Storage::disk('local')->exists($record->justification_attachment_path), 404);

        return Storage::disk('local')->download($record->justification_attachment_path, null, ['X-Content-Type-Options' => 'nosniff']);
    }
}
