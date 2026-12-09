<?php

namespace Tests\Feature;

use App\Models\AttendanceRecord;
use App\Models\CourseOffering;
use App\Models\Evaluation;
use App\Models\Grade;
use App\Models\Period;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Services\AcademicService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AcademicFlowsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    private function user(string $username): User
    {
        return User::where('username', $username)->firstOrFail();
    }

    private function offering(): CourseOffering
    {
        return CourseOffering::with('enrollments')->firstOrFail();
    }

    public function test_teacher_can_register_attendance_for_a_session(): void
    {
        $offering = $this->offering();
        $session = $offering->attendanceSessions()->firstOrFail();
        $enrollments = $offering->enrollments;

        $statuses = [];

        foreach ($enrollments as $index => $enrollment) {
            $statuses[$enrollment->id] = $index === 0 ? 'FI' : 'P';
        }

        $this->actingAs($this->user('ctorres'))
            ->put(route('teacher.attendance.records.update', $session), ['statuses' => $statuses])
            ->assertRedirect();

        $first = $enrollments->first();

        $this->assertDatabaseHas('attendance_records', [
            'attendance_session_id' => $session->id,
            'enrollment_id' => $first->id,
            'status' => 'FI',
        ]);
    }

    public function test_teacher_can_create_a_new_session(): void
    {
        $offering = $this->offering();
        $before = $offering->attendanceSessions()->count();

        $this->actingAs($this->user('ctorres'))
            ->post(route('teacher.attendance.sessions.store'), [
                'course_offering_id' => $offering->id,
                'date' => now()->toDateString(),
                'topic' => 'Sesión de refuerzo',
            ])
            ->assertRedirect();

        $this->assertSame($before + 1, $offering->attendanceSessions()->count());
    }

    public function test_teacher_can_justify_an_absence(): void
    {
        $offering = $this->offering();

        $record = AttendanceRecord::whereHas('session', fn ($q) => $q->where('course_offering_id', $offering->id))
            ->where('status', 'FI')
            ->firstOrFail();

        $this->actingAs($this->user('ctorres'))
            ->put(route('teacher.attendance.justify', $record), ['justification' => 'Certificado médico', 'justification_document_number' => 'CM-2026-001'])
            ->assertRedirect();

        $this->assertSame('FJ', $record->fresh()->status);
        $this->assertSame('Certificado médico', $record->fresh()->justification);
    }

    public function test_teacher_can_register_grades(): void
    {
        $offering = $this->offering();
        $evaluation = Evaluation::where('course_offering_id', $offering->id)->firstOrFail();

        $scores = [];

        foreach ($offering->enrollments as $enrollment) {
            $scores[$enrollment->id] = 20;
        }

        $this->actingAs($this->user('ctorres'))
            ->put(route('teacher.evaluations.update', $evaluation), ['scores' => $scores])
            ->assertRedirect();

        $this->assertSame(
            $offering->enrollments->count(),
            Grade::where('evaluation_id', $evaluation->id)->where('score', 20)->count()
        );
    }

    public function test_grades_out_of_range_are_rejected(): void
    {
        $offering = $this->offering();
        $evaluation = Evaluation::where('course_offering_id', $offering->id)->firstOrFail();
        $enrollment = $offering->enrollments->first();

        $this->actingAs($this->user('ctorres'))
            ->put(route('teacher.evaluations.update', $evaluation), [
                'scores' => [$enrollment->id => 25],
            ])
            ->assertSessionHasErrors('scores.'.$enrollment->id);
    }

    public function test_teacher_cannot_grade_a_course_that_is_not_theirs(): void
    {
        $other = User::create([
            'username' => 'jperez',
            'first_name' => 'Juan',
            'last_name' => 'Pérez',
            'email' => 'jperez@example.com',
            'password' => 'docente123',
            'status' => User::STATUS_ACTIVE,
        ]);
        $other->roles()->sync([Role::where('slug', 'docente')->value('id')]);

        $evaluation = Evaluation::firstOrFail();

        $this->actingAs($other)
            ->put(route('teacher.evaluations.update', $evaluation), ['scores' => []])
            ->assertNotFound();
    }

    public function test_admin_can_create_a_user_with_roles(): void
    {
        $roleId = Role::where('slug', 'estudiante')->value('id');

        $this->actingAs($this->user('admin'))
            ->post(route('admin.users.store'), [
                'first_name' => 'Rosa',
                'last_name' => 'Huamán',
                'username' => '2026006',
                'email' => '2026006@pedropdiaz.edu.pe',
                'password' => 'temporal123',
                'status' => 'activo',
                'must_change_password' => 1,
                'roles' => [$roleId],
            ])
            ->assertRedirect(route('admin.users.index'));

        $user = User::where('username', '2026006')->firstOrFail();

        $this->assertSame('Rosa Huamán', $user->full_name);
        $this->assertTrue($user->must_change_password);
        $this->assertTrue($user->hasRole('Estudiante'));
    }

    public function test_admin_can_update_a_user_and_block_it(): void
    {
        $student = $this->user('2026001');

        $this->actingAs($this->user('admin'))
            ->put(route('admin.users.update', $student), [
                'first_name' => 'Ana',
                'last_name' => 'Vargas Ríos',
                'username' => '2026001',
                'email' => '2026001@pedropdiaz.edu.pe',
                'status' => 'bloqueado',
                'roles' => [Role::where('slug', 'estudiante')->value('id')],
            ])
            ->assertRedirect(route('admin.users.index'));

        $student->refresh();

        $this->assertSame('Ana Vargas Ríos', $student->full_name);
        $this->assertSame('bloqueado', $student->status);
    }

    public function test_admin_can_update_role_permissions(): void
    {
        $teacher = Role::where('slug', 'docente')->firstOrFail();

        $this->actingAs($this->user('admin'))
            ->put(route('admin.roles.permissions', $teacher), ['permissions' => Permission::orderBy('id')->limit(2)->pluck('id')->all()])
            ->assertRedirect()->assertSessionHasNoErrors();

        $this->assertSame(2, $teacher->fresh()->permissions()->count());
    }

    public function test_admin_can_open_a_period_and_enroll_a_student(): void
    {
        $offering = $this->offering();
        $student = User::create([
            'username' => '2026010',
            'first_name' => 'Jorge',
            'last_name' => 'Salas',
            'email' => '2026010@pedropdiaz.edu.pe',
            'password' => 'estudiante123',
            'status' => User::STATUS_ACTIVE,
        ]);
        $student->roles()->sync([Role::where('slug', 'estudiante')->value('id')]);

        $this->actingAs($this->user('admin'))
            ->post(route('admin.academic.enrollments.store'), [
                'course_offering_id' => $offering->id,
                'student_id' => $student->id,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('enrollments', [
            'course_offering_id' => $offering->id,
            'student_id' => $student->id,
        ]);
    }

    public function test_admin_can_change_the_current_period(): void
    {
        $period = Period::where('name', '2026-I')->firstOrFail();

        $this->actingAs($this->user('admin'))
            ->put(route('admin.academic.periods.current', $period))
            ->assertRedirect();

        $this->assertTrue($period->fresh()->is_current);
        $this->assertFalse(Period::where('name', '2026-II')->firstOrFail()->is_current);
    }

    public function test_profile_can_be_updated(): void
    {
        $admin = $this->user('admin');

        $this->actingAs($admin)
            ->put(route('profile.update'), ['email' => 'coordinacion@example.com'])
            ->assertRedirect(route('profile.edit'));

        $this->assertSame('coordinacion@example.com', $admin->fresh()->email);
    }

    public function test_profile_password_can_be_changed(): void
    {
        $admin = $this->user('admin');

        $this->actingAs($admin)
            ->put(route('profile.password'), [
                'current_password' => 'admin123',
                'password' => 'nuevaClave2026',
                'password_confirmation' => 'nuevaClave2026',
            ])
            ->assertRedirect(route('profile.edit'));

        $this->assertTrue(Hash::check('nuevaClave2026', $admin->fresh()->password));
    }

    public function test_attendance_summary_calculates_the_academic_status(): void
    {
        $offering = $this->offering();
        $service = app(AcademicService::class);

        $summary = $service->offeringSummary($offering);

        $this->assertSame(3, $summary['counts']['Aprobado']);
        $this->assertSame(1, $summary['counts']['Desaprobado']);
        $this->assertSame(1, $summary['counts']['DPI']);

        $luis = collect($summary['rows'])->firstWhere('student.username', '2026004');

        $this->assertSame('DPI', $luis['condition']);
        $this->assertSame(13, $luis['final']);
        $this->assertEqualsWithDelta(31.25, $luis['attendance']['fi_percent'], 0.001);
    }
}
