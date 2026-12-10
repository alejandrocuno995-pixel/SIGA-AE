<?php

namespace Tests\Feature;

use App\Models\AttendanceRecord;
use App\Models\Course;
use App\Models\CourseOffering;
use App\Models\Enrollment;
use App\Models\Grade;
use App\Models\Period;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlanCompletionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function user(string $name): User
    {
        return User::where('username', $name)->firstOrFail();
    }

    private function offering(): CourseOffering
    {
        return CourseOffering::firstOrFail();
    }

    private function student(string $name): User
    {
        $student = User::create(['username' => $name, 'first_name' => 'Estudiante', 'last_name' => $name,
            'email' => $name.'@example.test', 'password' => 'prueba123', 'status' => 'activo']);
        $student->roles()->attach(Role::where('slug', 'estudiante')->value('id'));

        return $student;
    }

    private function otherOffering(?Period $period = null): CourseOffering
    {
        $old = $this->offering();
        $course = Course::create(['program_id' => $old->course->program_id, 'code' => 'PW-401',
            'name' => 'Programación Web', 'total_hours' => 80, 'credits' => 4]);

        return CourseOffering::create(['course_id' => $course->id, 'period_id' => $period?->id ?? $old->period_id,
            'teacher_id' => $old->teacher_id, 'semester' => 'IV', 'section' => 'B', 'turn' => 'Noche']);
    }

    public function test_justification_requires_document_and_reason(): void
    {
        $record = AttendanceRecord::where('status', 'FI')->firstOrFail();
        $this->actingAs($this->user('ctorres'))->putJson(route('teacher.attendance.justify', $record),
            ['justification' => 'Certificado'])->assertUnprocessable()->assertJsonValidationErrors('justification_document_number');
        $this->assertSame('FI', $record->fresh()->status);
    }

    public function test_admin_and_teacher_can_record_documented_justifications(): void
    {
        foreach (['admin' => 'admin', 'ctorres' => 'teacher'] as $name => $prefix) {
            $record = AttendanceRecord::where('status', 'FI')->firstOrFail();
            $actor = $this->user($name);
            $this->actingAs($actor)->put(route($prefix.'.attendance.justify', $record),
                ['justification' => 'Atención médica', 'justification_document_number' => 'CM-001'])
                ->assertRedirect()->assertSessionHasNoErrors();
            $this->assertDatabaseHas('attendance_records', ['id' => $record->id, 'status' => 'FJ',
                'justification_document_number' => 'CM-001', 'justified_by' => $actor->id]);
            $this->assertNotNull($record->fresh()->justified_at);
        }
    }

    public function test_justification_cannot_change_a_presence_or_a_foreign_course(): void
    {
        $record = AttendanceRecord::where('status', 'P')->firstOrFail();
        $data = ['justification' => 'Prueba', 'justification_document_number' => 'DOC-1'];
        $this->actingAs($this->user('ctorres'))->putJson(route('teacher.attendance.justify', $record), $data)->assertUnprocessable();
        $foreign = $this->student('docente-nuevo');
        $foreign->roles()->sync([Role::where('slug', 'docente')->value('id')]);
        $this->actingAs($foreign)->putJson(route('teacher.attendance.justify', $record), $data)->assertForbidden();
        $this->actingAs($this->user('2026002'))->putJson(route('admin.attendance.justify', $record), $data)->assertForbidden();
        $this->assertSame('P', $record->fresh()->status);
    }

    public function test_attendance_rejects_whole_batch_if_it_contains_foreign_enrollment(): void
    {
        $record = AttendanceRecord::where('status', 'FI')->firstOrFail();
        $foreign = $this->otherOffering()->enrollments()->create(['student_id' => $this->user('2026002')->id, 'status' => 'matriculado']);
        $this->actingAs($this->user('ctorres'))->putJson(route('teacher.attendance.records.update', $record->session),
            ['statuses' => [$record->enrollment_id => 'P', $foreign->id => 'FI']])->assertUnprocessable();
        $this->assertSame('FI', $record->fresh()->status);
        $this->assertDatabaseMissing('attendance_records', ['enrollment_id' => $foreign->id]);
    }

    public function test_session_number_cannot_repeat_within_a_course(): void
    {
        $offering = $this->offering();
        $number = $offering->attendanceSessions()->firstOrFail()->number;
        $count = $offering->attendanceSessions()->count();
        $this->actingAs($this->user('ctorres'))->postJson(route('teacher.attendance.sessions.store'),
            ['course_offering_id' => $offering->id, 'number' => $number, 'date' => today()->toDateString()])
            ->assertUnprocessable()->assertJsonValidationErrors('number');
        $this->assertSame($count, $offering->attendanceSessions()->count());
        $this->get(route('teacher.attendance.index'))->assertSee('Marcar todos presentes');
    }

    public function test_bulk_enrollment_registers_all_selected_students(): void
    {
        $ids = [$this->student('nuevo1')->id, $this->student('nuevo2')->id];
        $this->actingAs($this->user('admin'))->post(route('admin.academic.enrollments.bulk'),
            ['course_offering_id' => $this->offering()->id, 'student_ids' => $ids])->assertRedirect()->assertSessionHasNoErrors();
        foreach ($ids as $id) {
            $this->assertDatabaseHas('enrollments', ['student_id' => $id, 'status' => 'matriculado']);
        }
    }

    public function test_bulk_enrollment_rolls_back_duplicates_and_rejects_nonstudents(): void
    {
        $new = $this->student('nuevo1');
        $this->actingAs($this->user('admin'))->postJson(route('admin.academic.enrollments.bulk'),
            ['course_offering_id' => $this->offering()->id, 'student_ids' => [$new->id, $this->user('2026002')->id]])->assertUnprocessable();
        $this->assertDatabaseMissing('enrollments', ['student_id' => $new->id]);
        $this->postJson(route('admin.academic.enrollments.bulk'),
            ['course_offering_id' => $this->offering()->id, 'student_ids' => [$new->id, $this->user('admin')->id]])->assertUnprocessable();
        $this->assertDatabaseMissing('enrollments', ['student_id' => $new->id]);
    }

    public function test_closed_grading_window_blocks_both_grade_entry_routes(): void
    {
        $offering = $this->offering();
        $offering->update(['grading_enabled' => false]);
        $evaluation = $offering->evaluations()->firstOrFail();
        $grade = Grade::where('evaluation_id', $evaluation->id)->firstOrFail();
        $score = $grade->score;
        $this->actingAs($this->user('ctorres'))->postJson(route('calificaciones.store', $offering),
            ['notas' => [$grade->enrollment_id => [$evaluation->id => 20]]])->assertUnprocessable()->assertJsonValidationErrors('grading');
        $this->putJson(route('teacher.evaluations.update', $evaluation),
            ['scores' => [$grade->enrollment_id => 20]])->assertUnprocessable()->assertJsonValidationErrors('grading');
        $this->assertEquals($score, $grade->fresh()->score);
        $this->get(route('calificaciones.index', $offering))->assertOk()->assertSee('registro de notas está cerrado');
    }

    public function test_admin_controls_dates_and_teacher_cannot_open_grading(): void
    {
        $offering = $this->offering();
        $url = route('admin.academic.grading.update', $offering);
        $data = ['reason' => 'Calendario del periodo académico', 'grading_enabled' => true, 'grading_starts_on' => '2026-12-09', 'grading_ends_on' => '2026-12-10'];
        $this->actingAs($this->user('ctorres'))->putJson($url, $data)->assertForbidden();
        $this->actingAs($this->user('admin'))->put($url, $data)->assertRedirect()->assertSessionHasNoErrors();
        $this->travelTo(now()->setDate(2026, 12, 9));
        $this->assertTrue($offering->fresh()->gradesAreOpen());
        $this->travelTo(now()->setDate(2026, 12, 10));
        $this->assertTrue($offering->fresh()->gradesAreOpen());
        $this->travelTo(now()->setDate(2026, 12, 11));
        $this->assertFalse($offering->fresh()->gradesAreOpen());
        $this->travelBack();
        $this->putJson($url, array_replace($data, ['grading_ends_on' => '2026-12-01']))->assertUnprocessable();
    }

    public function test_legacy_grade_form_rejects_foreign_enrollments_atomically(): void
    {
        $offering = $this->offering();
        $evaluation = $offering->evaluations()->firstOrFail();
        $grade = Grade::where('evaluation_id', $evaluation->id)->firstOrFail();
        $score = $grade->score;
        $foreign = $this->otherOffering()->enrollments()->create(['student_id' => $this->user('2026002')->id, 'status' => 'matriculado']);
        $this->actingAs($this->user('ctorres'))->putJson(route('teacher.evaluations.update', $evaluation),
            ['scores' => [$grade->enrollment_id => 20, $foreign->id => 15]])->assertUnprocessable();
        $this->assertEquals($score, $grade->fresh()->score);
    }

    public function test_student_can_select_other_courses_and_pdf_contains_all_their_courses(): void
    {
        $offering = $this->otherOffering();
        $enrollment = $offering->enrollments()->create(['student_id' => $this->user('2026002')->id, 'status' => 'matriculado']);
        $offering->evaluations()->create(['name' => 'Proyecto web', 'weight' => 100, 'sort_order' => 1]);
        $this->actingAs($this->user('2026002'))->get(route('student.grades.index', ['matricula' => $enrollment->id]))
            ->assertOk()->assertViewHas('enrollment', fn ($e) => $e->id === $enrollment->id)->assertSee('Proyecto web');
        $this->get(route('student.attendance.index', ['matricula' => $enrollment->id]))->assertOk()->assertSee('Programación Web');
        $this->get(route('student.report-card'))->assertOk()->assertViewHas('rows', fn ($rows) => $rows->count() === 2)
            ->assertSee('Proyecto web')->assertSee('Base de Datos');
        $response = $this->get(route('student.report-card.pdf'))->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-', $response->getContent());
    }

    public function test_student_history_includes_retired_enrollments_without_exposing_other_students(): void
    {
        $oldPeriod = Period::where('is_current', false)->firstOrFail();
        $offering = $this->otherOffering($oldPeriod);
        $enrollment = $offering->enrollments()->create(['student_id' => $this->user('2026002')->id, 'status' => 'retirado']);
        $this->actingAs($this->user('2026002'))->get(route('student.grades.index', ['periodo' => $oldPeriod->id, 'matricula' => $enrollment->id]))
            ->assertOk()->assertSee('retirado')->assertSee($oldPeriod->name);
        $foreign = Enrollment::where('student_id', $this->user('2026001')->id)->firstOrFail();
        $this->get(route('student.grades.index', ['matricula' => $foreign->id]))->assertNotFound();
        $this->get(route('student.report-card.pdf', ['periodo' => 99999]))->assertNotFound();
    }

    public function test_student_without_enrollment_sees_empty_screens_instead_of_errors(): void
    {
        $this->actingAs($this->student('sin-matricula'));
        foreach (['student.grades.index', 'student.attendance.index', 'student.report-card'] as $route) {
            $this->get(route($route))->assertOk()->assertSee('matrículas');
        }
        $this->get(route('student.report-card.pdf'))->assertNotFound();
    }

    public function test_revoked_report_permission_blocks_direct_downloads_without_blocking_grades(): void
    {
        $teacher = $this->user('ctorres');
        $permission = Permission::where('slug', 'reportes.generar')->firstOrFail();
        $role = Role::where('slug', 'docente')->firstOrFail();
        $role->permissions()->detach($permission->id);
        $offering = $this->offering();
        $this->actingAs($teacher->fresh())->get(route('reports.acta.pdf', $offering))->assertForbidden();
        $this->get(route('reports.attendance.export', [$offering, 'csv']))->assertForbidden();
        $this->get(route('calificaciones.index', $offering))->assertOk();
    }
}
