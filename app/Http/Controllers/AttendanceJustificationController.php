<?php

namespace App\Http\Controllers;

use App\Models\AttendanceRecord;
use App\Models\CourseOffering;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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
        ], [], ['justification' => 'motivo', 'justification_document_number' => 'número de documento']);
        DB::transaction(function () use ($data, $request, $record, $offering) {
            CourseOffering::whereKey($offering->id)->lockForUpdate()->firstOrFail();
            $locked = AttendanceRecord::whereKey($record->id)->lockForUpdate()->firstOrFail();
            if ($locked->status !== AttendanceRecord::ABSENT_UNJUSTIFIED) {
                throw ValidationException::withMessages(['justification' => 'Solo se pueden justificar faltas injustificadas.']);
            }
            $locked->update($data + ['status' => AttendanceRecord::ABSENT_JUSTIFIED,
                'justified_by' => $request->user()->id, 'justified_at' => now()]);
        });

        return redirect()->route($admin ? 'admin.attendance.index' : 'teacher.attendance.index',
            $admin ? [] : ['curso' => $offering->id, 'sesion' => $record->attendance_session_id])
            ->with('status', 'La falta se justificó correctamente.');
    }
}
