<?php

namespace App\Services;

use App\Models\AttendanceRecord;
use App\Models\CourseOffering;
use App\Models\Enrollment;

/**
 * Reglas académicas del sistema.
 *
 * - Promedio  : suma de (nota x peso) entre la suma de pesos, con 2 decimales.
 * - Nota final: promedio redondeado al entero más cercano (escala 0 - 20).
 * - Condición : DPI si supera el % máximo de faltas injustificadas; en caso
 *               contrario Aprobado (>= nota aprobatoria) o Desaprobado.
 */
class AcademicService
{
    public const APROBADO = 'Aprobado';

    public const DESAPROBADO = 'Desaprobado';

    public const DPI = 'DPI';

    public const PENDIENTE = 'Pendiente';

    public const SITUACION_REGULAR = 'Regular';

    /**
     * Resumen académico de una matrícula: notas, condición y asistencia.
     *
     * @return array{average: float|null, final: int|null, condition: string, attendance: array<string, mixed>}
     */
    public function summary(Enrollment $enrollment, ?int $sessionCount = null): array
    {
        $enrollment->loadMissing(['grades.evaluation', 'offering.evaluations', 'offering.attendanceSessions']);

        [$average, $final] = $this->grades($enrollment);

        $attendance = $this->attendance($enrollment, $sessionCount);
        $condition = $this->condition($average, $final, $attendance['fi_percent']);

        return [
            'average' => $average,
            'final' => $final,
            'condition' => $condition,
            'attendance' => $attendance,
        ];
    }

    /**
     * Promedio ponderado y nota final de una matrícula.
     *
     * @return array{0: float|null, 1: int|null}
     */
    public function grades(Enrollment $enrollment): array
    {
        $enrollment->loadMissing(['grades', 'offering.evaluations']);

        $evaluations = $enrollment->offering->evaluations;

        if ($evaluations->isEmpty()) {
            return [null, null];
        }

        $scores = $enrollment->grades->keyBy('evaluation_id');

        $weighted = 0.0;
        $weights = 0;

        foreach ($evaluations as $evaluation) {
            $score = $scores->get($evaluation->id)?->score;

            if ($score === null) {
                return [null, null];
            }

            $weighted += $score * $evaluation->weight;
            $weights += $evaluation->weight;
        }

        if ($weights === 0) {
            return [null, null];
        }

        $average = round($weighted / $weights, 2);

        return [$average, (int) round($average)];
    }

    /**
     * Consolidado de asistencia (P, T, FI, FJ) y porcentaje de faltas injustificadas.
     *
     * @return array<string, mixed>
     */
    public function attendance(Enrollment $enrollment, ?int $sessionCount = null): array
    {
        $enrollment->loadMissing(['attendanceRecords', 'offering.attendanceSessions']);

        $records = $enrollment->attendanceRecords;
        $total = $sessionCount ?? $enrollment->offering->attendanceSessions->count();
        $total = max($total, $records->count());

        $counts = $records->countBy('status');

        $present = (int) ($counts[AttendanceRecord::PRESENT] ?? 0);
        $late = (int) ($counts[AttendanceRecord::LATE] ?? 0);
        $unjustified = (int) ($counts[AttendanceRecord::ABSENT_UNJUSTIFIED] ?? 0);
        $justified = (int) ($counts[AttendanceRecord::ABSENT_JUSTIFIED] ?? 0);

        $percent = $total > 0 ? round($unjustified / $total * 100, 2) : 0.0;

        return [
            'total' => $total,
            'p' => $present,
            't' => $late,
            'fi' => $unjustified,
            'fj' => $justified,
            'fi_percent' => $percent,
            'situation' => $this->situation($percent),
        ];
    }

    public function situation(float $unjustifiedPercent): string
    {
        return $unjustifiedPercent > $this->maxUnjustifiedPercent()
            ? self::DPI
            : self::SITUACION_REGULAR;
    }

    public function condition(?float $average, ?int $final, float $unjustifiedPercent): string
    {
        if ($unjustifiedPercent > $this->maxUnjustifiedPercent()) {
            return self::DPI;
        }

        if ($average === null || $final === null) {
            return self::PENDIENTE;
        }

        return $final >= $this->passingGrade() ? self::APROBADO : self::DESAPROBADO;
    }

    /**
     * Consolidado de todo un curso: filas por estudiante y totales.
     *
     * @return array{rows: array<int, array<string, mixed>>, counts: array<string, int>}
     */
    public function offeringSummary(CourseOffering $offering): array
    {
        $offering->loadMissing([
            'course', 'period', 'teacher', 'evaluations',
            'attendanceSessions',
            'enrollments.student',
            'enrollments.grades',
            'enrollments.attendanceRecords',
        ]);

        $sessionCount = $offering->attendanceSessions->count();

        $rows = $offering->enrollments
            ->sortBy(fn (Enrollment $enrollment) => $enrollment->student->username)
            ->values()
            ->map(function (Enrollment $enrollment) use ($sessionCount) {
                $summary = $this->summary($enrollment, $sessionCount);

                return [
                    'enrollment' => $enrollment,
                    'student' => $enrollment->student,
                    'scores' => $enrollment->grades->keyBy('evaluation_id'),
                    'average' => $summary['average'],
                    'final' => $summary['final'],
                    'condition' => $summary['condition'],
                    'attendance' => $summary['attendance'],
                ];
            })
            ->all();

        $counts = [
            'total' => count($rows),
            self::APROBADO => 0,
            self::DESAPROBADO => 0,
            self::DPI => 0,
            self::PENDIENTE => 0,
        ];

        foreach ($rows as $row) {
            $counts[$row['condition']] = ($counts[$row['condition']] ?? 0) + 1;
        }

        return ['rows' => $rows, 'counts' => $counts];
    }

    /**
     * Totales de asistencia por estudiante de un curso (reporte de asistencia).
     *
     * @return array{sessionCount: int, rows: array<int, array<string, mixed>>}
     */
    public function attendanceReport(CourseOffering $offering): array
    {
        $offering->loadMissing([
            'course', 'period', 'teacher', 'attendanceSessions',
            'enrollments.student', 'enrollments.attendanceRecords',
        ]);

        $sessionCount = $offering->attendanceSessions->count();

        $rows = $offering->enrollments
            ->sortBy(fn (Enrollment $enrollment) => $enrollment->student->username)
            ->values()
            ->map(fn (Enrollment $enrollment) => [
                'enrollment' => $enrollment,
                'student' => $enrollment->student,
                'attendance' => $this->attendance($enrollment, $sessionCount),
            ])
            ->all();

        return ['sessionCount' => $sessionCount, 'rows' => $rows];
    }

    public function passingGrade(): int
    {
        return (int) config('institution.grading.passing', 13);
    }

    public function maxUnjustifiedPercent(): float
    {
        return (float) config('institution.attendance.max_unjustified_percent', 30);
    }
}
