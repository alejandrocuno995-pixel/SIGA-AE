<?php

namespace Tests\Feature;

use App\Models\CourseOffering;
use App\Models\Evaluation;
use App\Models\Grade;
use App\Models\Role;
use App\Models\User;
use App\Services\AcademicService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModuleFourIntegrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->actingAs(User::where('username', 'ctorres')->firstOrFail());
    }

    private function offering(): CourseOffering
    {
        return CourseOffering::firstOrFail();
    }

    private function criterion(array $changes = []): array
    {
        return array_replace([
            'name' => 'Recuperación del curso', 'type' => 'RECUPERACION', 'weight' => 0,
            'sort_order' => 4, 'is_active' => true, 'is_gradable' => true,
        ], $changes);
    }

    public function test_criteria_and_matrix_are_available_for_teacher_and_admin(): void
    {
        $offering = $this->offering();
        $this->get(route('criterios.index', $offering))->assertOk()->assertSee('Criterios de evaluación');
        $this->get(route('calificaciones.index', $offering))->assertOk()->assertSee('Guardar calificaciones');
        $this->actingAs(User::where('username', 'admin')->firstOrFail())
            ->get(route('criterios.index', $offering))->assertOk();
    }

    public function test_recovery_improves_final_and_pdf_uses_the_same_calculation(): void
    {
        $offering = $this->offering();
        $this->post(route('criterios.store', $offering), $this->criterion())->assertRedirect()->assertSessionHasNoErrors();
        $recovery = Evaluation::where('type', 'RECUPERACION')->firstOrFail();
        $enrollment = $offering->enrollments()->whereHas('student', fn ($q) => $q->where('username', '2026005'))->firstOrFail();
        $this->postJson(route('calificaciones.store', $offering), [
            'notas' => [$enrollment->id => [$recovery->id => '16.50']],
        ])->assertOk()->assertJsonPath('message', 'Calificaciones guardadas correctamente.');
        $result = app(AcademicService::class)->summary($enrollment->fresh());
        $this->assertSame(17, $result['final']);
        $this->assertSame('Aprobado', $result['condition']);
        $this->get(route('reports.boleta.pdf', $enrollment))->assertOk()->assertHeader('content-type', 'application/pdf');
    }

    public function test_recovery_does_not_lower_final_or_override_dpi(): void
    {
        $offering = $this->offering();
        $this->post(route('criterios.store', $offering), $this->criterion())->assertRedirect();
        $recovery = Evaluation::where('type', 'RECUPERACION')->firstOrFail();
        $enrollment = $offering->enrollments()->whereHas('student', fn ($q) => $q->where('username', '2026004'))->firstOrFail();
        $this->postJson(route('calificaciones.store', $offering), ['notas' => [$enrollment->id => [$recovery->id => 5]]])->assertOk();
        $result = app(AcademicService::class)->summary($enrollment->fresh());
        $this->assertSame(13, $result['final']);
        $this->assertSame('DPI', $result['condition']);
    }

    public function test_deactivation_keeps_grades_and_incomplete_weights_do_not_produce_final(): void
    {
        $offering = $this->offering();
        $criterion = $offering->evaluations()->firstOrFail();
        $count = $criterion->grades()->count();
        $this->delete(route('criterios.destroy', [$offering, $criterion]))->assertRedirect();
        $this->assertFalse($criterion->fresh()->is_active);
        $this->assertSame($count, $criterion->grades()->count());
        $this->assertNull(app(AcademicService::class)->summary($offering->enrollments()->firstOrFail())['final']);
    }

    public function test_decimal_weights_and_non_gradable_indicators_are_supported(): void
    {
        $offering = $this->offering();
        $first = $offering->evaluations()->firstOrFail();
        $this->put(route('criterios.update', [$offering, $first]), $this->criterion([
            'name' => $first->name, 'type' => 'EVALUACION_CONTINUA', 'weight' => 20.25, 'sort_order' => 1,
        ]))->assertRedirect()->assertSessionHasNoErrors();
        $this->post(route('criterios.store', $offering), $this->criterion([
            'name' => 'Exposición', 'type' => 'EVALUACION_CONTINUA', 'weight' => 9.75,
        ]))->assertRedirect()->assertSessionHasNoErrors();
        $this->assertEquals(100, $offering->evaluations()->sum('weight'));
        $this->post(route('criterios.store', $offering), $this->criterion([
            'name' => 'Capacidad general', 'type' => 'CAPACIDAD', 'weight' => 25, 'is_gradable' => false,
        ]))->assertRedirect()->assertSessionHasNoErrors();
        $this->assertDatabaseHas('evaluations', ['name' => 'Capacidad general', 'weight' => 0, 'is_gradable' => false]);
    }

    public function test_excess_weight_duplicate_recovery_and_foreign_grades_are_rejected_atomically(): void
    {
        $offering = $this->offering();
        $this->post(route('criterios.store', $offering), $this->criterion([
            'name' => 'Trabajo', 'type' => 'INDICADOR', 'weight' => 10,
        ]))->assertSessionHasErrors('weight');
        $this->post(route('criterios.store', $offering), $this->criterion())->assertRedirect()->assertSessionHasNoErrors();
        $this->post(route('criterios.store', $offering), $this->criterion(['name' => 'Otra recuperación']))->assertSessionHasErrors('type');
        $enrollment = $offering->enrollments()->firstOrFail();
        $evaluation = $offering->evaluations()->firstOrFail();
        $before = Grade::where('enrollment_id', $enrollment->id)->where('evaluation_id', $evaluation->id)->value('score');
        $this->postJson(route('calificaciones.store', $offering), ['notas' => [$enrollment->id => [$evaluation->id => 20, 999999 => 10]]])
            ->assertUnprocessable()->assertJsonValidationErrors('notas');
        $this->assertEquals($before, Grade::where('enrollment_id', $enrollment->id)->where('evaluation_id', $evaluation->id)->value('score'));
    }

    public function test_student_and_unassigned_teacher_cannot_modify_criteria_or_grades(): void
    {
        $offering = $this->offering();
        $this->actingAs(User::where('username', '2026002')->firstOrFail())
            ->post(route('criterios.store', $offering), $this->criterion())->assertForbidden();
        $other = User::create(['username' => 'otro-profesor', 'first_name' => 'Otro', 'last_name' => 'Profesor', 'email' => 'otro@example.com', 'password' => 'prueba123', 'status' => 'activo']);
        $other->roles()->sync([Role::where('slug', 'docente')->value('id')]);
        $this->actingAs($other)->get(route('calificaciones.index', $offering))->assertForbidden();
        $this->post(route('criterios.store', $offering), $this->criterion())->assertForbidden();
    }

    public function test_invalid_scores_are_rejected_and_clearing_a_score_does_not_delete_other_grades(): void
    {
        $offering = $this->offering();
        $enrollment = $offering->enrollments()->firstOrFail();
        $evaluation = $offering->evaluations()->firstOrFail();
        $route = route('calificaciones.store', $offering);
        $this->postJson($route, ['notas' => [$enrollment->id => [$evaluation->id => 20.001]]])->assertUnprocessable();
        $before = Grade::count();
        $this->postJson($route, ['notas' => [$enrollment->id => [$evaluation->id => null]]])->assertOk();
        $this->assertSame($before - 1, Grade::count());
    }
}
