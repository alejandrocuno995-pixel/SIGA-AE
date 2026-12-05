<?php

namespace Database\Seeders;

use App\Models\AttendanceRecord;
use App\Models\AttendanceSession;
use App\Models\Course;
use App\Models\CourseOffering;
use App\Models\Enrollment;
use App\Models\Evaluation;
use App\Models\Grade;
use App\Models\Period;
use App\Models\Program;
use App\Models\User;
use Illuminate\Database\Seeder;

class AcademicSeeder extends Seeder
{
    /**
     * Datos académicos de demostración: período 2026-II, curso Base de Datos,
     * 5 estudiantes matriculados, 3 evaluaciones y 16 sesiones de clase.
     */
    public function run(): void
    {
        $period2026I = Period::updateOrCreate(['name' => '2026-I'], [
            'starts_on' => '2026-03-30',
            'ends_on' => '2026-07-17',
            'is_current' => false,
        ]);

        $period = Period::updateOrCreate(['name' => '2026-II'], [
            'starts_on' => '2026-08-03',
            'ends_on' => '2026-11-27',
            'is_current' => true,
        ]);

        $program = Program::updateOrCreate(
            ['code' => 'DSI'],
            ['name' => 'Desarrollo de Sistemas de Información']
        );

        $course = Course::updateOrCreate(
            ['program_id' => $program->id, 'code' => 'BD-401'],
            ['name' => 'Base de Datos']
        );

        $teacher = User::where('username', 'ctorres')->firstOrFail();

        $offering = CourseOffering::updateOrCreate(
            [
                'course_id' => $course->id,
                'period_id' => $period->id,
                'section' => 'Única',
            ],
            [
                'teacher_id' => $teacher->id,
                'semester' => 'IV',
                'turn' => 'Noche',
            ]
        );

        $evaluations = [
            ['name' => 'Parcial 1', 'weight' => 30, 'sort_order' => 1],
            ['name' => 'Parcial 2', 'weight' => 40, 'sort_order' => 2],
            ['name' => 'Final', 'weight' => 30, 'sort_order' => 3],
        ];

        foreach ($evaluations as $data) {
            Evaluation::updateOrCreate(
                ['course_offering_id' => $offering->id, 'name' => $data['name']],
                $data + ['course_offering_id' => $offering->id]
            );
        }

        // Notas por estudiante (mismo orden que las evaluaciones).
        $scores = [
            '2026001' => [15, 17, 18],   // Ana Vargas     -> 16.70 / 17 / Aprobado
            '2026002' => [14, 15, 16],   // Diego Ramos    -> 15.00 / 15 / Aprobado
            '2026003' => [18, 18, 19],   // Lucía Mamani   -> 18.30 / 18 / Aprobado
            '2026004' => [12, 13, 14],   // Luis Quispe    -> 13.00 / 13 / DPI
            '2026005' => [9, 11, 12],    // María Flores   -> 10.70 / 11 / Desaprobado
        ];

        $evaluationModels = $offering->evaluations()->get();

        foreach ($scores as $username => $studentScores) {
            $student = User::where('username', $username)->firstOrFail();

            $enrollment = Enrollment::updateOrCreate(
                ['course_offering_id' => $offering->id, 'student_id' => $student->id],
                ['status' => Enrollment::STATUS_ENROLLED]
            );

            foreach ($evaluationModels as $index => $evaluation) {
                Grade::updateOrCreate(
                    ['enrollment_id' => $enrollment->id, 'evaluation_id' => $evaluation->id],
                    ['score' => $studentScores[$index]]
                );
            }
        }

        $this->seedAttendance($offering);
    }

    /**
     * 16 sesiones semanales y la asistencia de cada estudiante.
     */
    private function seedAttendance(CourseOffering $offering): void
    {
        $topics = [
            'Introducción a las bases de datos',
            'Modelo entidad-relación',
            'Modelo relacional',
            'Álgebra relacional',
            'SQL: definición de datos',
            'SQL: manipulación de datos',
            'Normalización: 1FN y 2FN',
            'Normalización: 3FN y FNBC',
            'Consultas con JOIN',
            'Subconsultas y vistas',
            'Índices y optimización',
            'Transacciones y propiedades ACID',
            'Procedimientos almacenados',
            'Disparadores y seguridad',
            'Repaso integrador',
            'Evaluación de cierre',
        ];

        $start = now()->setDate(2026, 8, 3)->startOfDay();

        $sessions = [];

        foreach ($topics as $index => $topic) {
            $sessions[] = AttendanceSession::updateOrCreate(
                ['course_offering_id' => $offering->id, 'number' => $index + 1],
                [
                    'date' => $start->copy()->addWeeks($index)->toDateString(),
                    'topic' => $topic,
                ]
            );
        }

        // Estados especiales por estudiante: posición de sesión (base 1) => estado.
        $exceptions = [
            '2026001' => [3 => 'T', 7 => 'FI'],
            '2026002' => [3 => 'T', 11 => 'FI', 15 => 'FJ'],
            '2026003' => [3 => 'T'],
            '2026004' => [2 => 'FI', 5 => 'FI', 9 => 'FI', 12 => 'FJ', 13 => 'FI', 15 => 'FI'],
            '2026005' => [3 => 'T', 4 => 'FI', 8 => 'FI', 14 => 'FI'],
        ];

        foreach ($exceptions as $username => $studentExceptions) {
            $student = User::where('username', $username)->firstOrFail();

            $enrollment = Enrollment::where('course_offering_id', $offering->id)
                ->where('student_id', $student->id)
                ->firstOrFail();

            foreach ($sessions as $session) {
                $status = $studentExceptions[$session->number] ?? AttendanceRecord::PRESENT;

                AttendanceRecord::updateOrCreate(
                    [
                        'attendance_session_id' => $session->id,
                        'enrollment_id' => $enrollment->id,
                    ],
                    [
                        'status' => $status,
                        'justification' => $status === AttendanceRecord::ABSENT_JUSTIFIED
                            ? 'Justificación presentada ante coordinación académica.'
                            : null,
                    ]
                );
            }
        }
    }
}
