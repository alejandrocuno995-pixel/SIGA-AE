<?php

namespace Tests\Feature;

use App\Models\CourseOffering;
use App\Models\Grade;
use App\Models\GradingExtensionRequest;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GradingDeadlineAndProfilesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function actor(string $name): User
    {
        return User::where('username', $name)->firstOrFail();
    }

    private function course(): CourseOffering
    {
        return CourseOffering::firstOrFail();
    }

    private function configure(?string $end = null): CourseOffering
    {
        $course = $this->course();
        $this->actingAs($this->actor('admin'))->putJson(route('admin.academic.grading.update', $course), [
            'grading_enabled' => true, 'grading_starts_on' => today()->subWeek()->toDateString(),
            'grading_ends_on' => $end ?? today()->toDateString(), 'reason' => 'Calendario académico autorizado',
        ])->assertRedirect()->assertSessionHasNoErrors();

        return $course->fresh();
    }

    private function accountData(User $user): array
    {
        return ['username' => $user->username, 'academic_code' => $user->academic_code,
            'first_name' => $user->first_name, 'last_name' => $user->last_name, 'email' => $user->email,
            'status' => 'activo', 'roles' => [$user->roles->first()->id]];
    }

    public function test_academic_code_is_independent_searchable_and_unique(): void
    {
        $student = $this->actor('2026002');
        $admin = $this->actor('admin');
        $data = $this->accountData($student);
        $data['academic_code'] = 'EST-TEST-02';
        $this->actingAs($admin)->putJson(route('admin.users.update', $student), $data)->assertRedirect()->assertSessionHasNoErrors();
        $this->assertSame('2026002', $student->fresh()->username);
        $this->get(route('admin.users.index', ['buscar' => 'EST-TEST-02']))->assertOk()->assertSee('EST-TEST-02')->assertSee('2026002');
        $other = $this->actor('2026003');
        $data = $this->accountData($other);
        $data['academic_code'] = 'EST-TEST-02';
        $this->putJson(route('admin.users.update', $other), $data)->assertUnprocessable()->assertJsonValidationErrors('academic_code');
    }

    public function test_only_one_of_the_three_profiles_can_be_assigned(): void
    {
        $student = $this->actor('2026002');
        $data = $this->accountData($student);
        $data['roles'] = Role::pluck('id')->all();
        $this->actingAs($this->actor('admin'))->putJson(route('admin.users.update', $student), $data)->assertUnprocessable();
        $other = Role::create(['name' => 'Otro', 'slug' => 'otro']);
        $data['roles'] = [$other->id];
        $this->putJson(route('admin.users.update', $student), $data)->assertUnprocessable();
        $this->get(route('admin.users.create'))->assertSee('name="roles[]"', false)->assertDontSee('>Otro<', false);
    }

    public function test_admin_cannot_remove_own_access_and_last_admin_is_protected(): void
    {
        $admin = $this->actor('admin');
        $data = $this->accountData($admin);
        $data['status'] = 'bloqueado';
        $this->actingAs($admin)->putJson(route('admin.users.update', $admin), $data)->assertUnprocessable();
        $data['status'] = 'activo';
        $data['roles'] = [Role::where('slug', 'docente')->value('id')];
        $this->putJson(route('admin.users.update', $admin), $data)->assertUnprocessable();
        $this->assertTrue($admin->fresh()->isActive());
        $this->assertTrue($admin->fresh()->isAdmin());
        $admin->roles->first()->permissions()->detach();
        $this->assertTrue($admin->fresh()->hasPermission(Permission::MANAGE_USERS));
        $this->get(route('admin.users.index'))->assertOk();
    }

    public function test_teacher_and_student_never_gain_administrative_permissions(): void
    {
        $permissionIds = Permission::pluck('id');
        foreach (['docente', 'estudiante'] as $slug) {
            Role::where('slug', $slug)->firstOrFail()->permissions()->sync($permissionIds);
        }
        foreach (['ctorres', '2026002'] as $name) {
            $user = $this->actor($name);
            $this->assertFalse($user->hasPermission(Permission::MANAGE_USERS));
            $this->actingAs($user)->getJson(route('admin.users.index'))->assertForbidden();
        }
        $this->assertFalse($this->actor('2026002')->hasPermission(Permission::REGISTER_GRADES));
        $this->actingAs($this->actor('admin'))->get(route('admin.roles.index'))->assertOk()->assertDontSee('Guardar permisos')->assertDontSee('Nuevo rol');
        $this->postJson('/admin/roles', ['name' => 'Otro'])->assertMethodNotAllowed();
    }

    public function test_teacher_gets_exactly_one_day_once_and_changes_are_audited(): void
    {
        $course = $this->configure();
        $before = $course->grading_ends_on->toDateString();
        $url = route('teacher.grading.extend', $course);
        $this->actingAs($this->actor('ctorres'))->postJson($url, ['reason' => 'Revisión de calificaciones', 'grading_ends_on' => today()->addYear()->toDateString()])->assertRedirect()->assertSessionHasNoErrors();
        $this->assertSame(today()->addDay()->toDateString(), $course->fresh()->grading_ends_on->toDateString());
        $this->postJson($url, ['reason' => 'Intento de segunda ampliación'])->assertUnprocessable();
        $event = $course->gradingDeadlineEvents()->where('user_id', $this->actor('ctorres')->id)->firstOrFail();
        $this->assertSame($before, $event->previous_ends_on->toDateString());
        $this->assertSame('Revisión de calificaciones', $event->reason);
    }

    public function test_requests_wait_for_admin_and_can_be_approved_only_once(): void
    {
        $course = $this->configure();
        $date = today()->addDays(4)->toDateString();
        $this->actingAs($this->actor('ctorres'))->postJson(route('teacher.grading.requests.store', $course),
            ['requested_ends_on' => $date, 'reason' => 'Consolidación de recuperación'])->assertRedirect()->assertSessionHasNoErrors();
        $request = GradingExtensionRequest::firstOrFail();
        $this->assertSame(today()->toDateString(), $course->fresh()->grading_ends_on->toDateString());
        $this->postJson(route('teacher.grading.requests.store', $course), ['requested_ends_on' => $date, 'reason' => 'Solicitud repetida'])->assertUnprocessable();
        $decision = route('admin.grading.requests.update', $request);
        $this->putJson($decision, ['decision' => 'aprobar', 'admin_comment' => 'Intento no autorizado'])->assertForbidden();
        $this->actingAs($this->actor('admin'))->putJson($decision, ['decision' => 'aprobar', 'admin_comment' => 'Ampliación autorizada por coordinación'])->assertRedirect()->assertSessionHasNoErrors();
        $this->assertSame('aprobada', $request->fresh()->status);
        $this->assertSame($date, $course->fresh()->grading_ends_on->toDateString());
        $this->putJson($decision, ['decision' => 'aprobar', 'admin_comment' => 'Segundo intento de aprobación'])->assertUnprocessable();
    }

    public function test_rejection_keeps_the_existing_deadline(): void
    {
        $course = $this->configure();
        $this->actingAs($this->actor('ctorres'))->postJson(route('teacher.grading.requests.store', $course),
            ['requested_ends_on' => today()->addDays(3)->toDateString(), 'reason' => 'Revisión del periodo'])->assertRedirect();
        $request = GradingExtensionRequest::firstOrFail();
        $this->actingAs($this->actor('admin'))->putJson(route('admin.grading.requests.update', $request),
            ['decision' => 'rechazar', 'admin_comment' => 'Se mantiene el calendario aprobado'])->assertRedirect();
        $this->assertSame('rechazada', $request->fresh()->status);
        $this->assertSame(today()->toDateString(), $course->fresh()->grading_ends_on->toDateString());
    }

    public function test_closed_or_old_windows_cannot_be_reopened_by_teacher(): void
    {
        $course = $this->configure(today()->subDays(3)->toDateString());
        $this->actingAs($this->actor('ctorres'))->postJson(route('teacher.grading.extend', $course), ['reason' => 'Ampliación fuera de tiempo'])->assertUnprocessable();
        $course->update(['grading_enabled' => false]);
        $this->postJson(route('teacher.grading.extend', $course), ['reason' => 'Intento de reapertura'])->assertUnprocessable();
    }

    public function test_other_teachers_and_students_cannot_change_course_deadlines(): void
    {
        $course = $this->configure();
        $other = $this->actor('2026003');
        $other->roles()->sync([Role::where('slug', 'docente')->value('id')]);
        foreach ([$other, $this->actor('2026002')] as $actor) {
            $this->actingAs($actor)->postJson(route('teacher.grading.extend', $course), ['reason' => 'Intento de cambio ajeno'])->assertForbidden();
            $this->postJson(route('teacher.grading.requests.store', $course), ['requested_ends_on' => today()->addDays(5)->toDateString(), 'reason' => 'Intento de solicitud ajena'])->assertForbidden();
        }
    }

    public function test_expired_deadline_blocks_writes_but_keeps_consultation_available(): void
    {
        $course = $this->configure(today()->subDay()->toDateString());
        $evaluation = $course->evaluations()->firstOrFail();
        $grade = Grade::where('evaluation_id', $evaluation->id)->firstOrFail();
        $before = $grade->score;
        $this->actingAs($this->actor('ctorres'))->putJson(route('teacher.evaluations.update', $evaluation), ['scores' => [$grade->enrollment_id => 18]])->assertUnprocessable();
        $this->assertEquals($before, $grade->fresh()->score);
        $this->postJson(route('teacher.evaluations.store'), ['course_offering_id' => $course->id,
            'name' => 'Evaluación fuera del plazo', 'weight' => 10])->assertUnprocessable()->assertJsonValidationErrors('grading');
        $this->get(route('teacher.evaluations.index'))->assertOk()->assertSee('Cerrado')->assertDontSee('+ Agregar evaluación');
        $this->postJson(route('teacher.grading.extend', $course), ['reason' => 'Consolidación de notas pendientes'])->assertRedirect();
        $this->putJson(route('teacher.evaluations.update', $evaluation), ['scores' => [$grade->enrollment_id => 18]])->assertRedirect()->assertSessionHasNoErrors();
        $this->assertEquals(18, $grade->fresh()->score);
        $this->actingAs($this->actor('2026002'))->get(route('student.grades.index'))->assertOk();
    }
}
