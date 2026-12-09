<?php

namespace Tests\Feature;

use App\Models\CourseOffering;
use App\Models\Evaluation;
use App\Models\Grade;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EvaluationCreationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function teacher(): User
    {
        return User::where('username', 'ctorres')->firstOrFail();
    }

    private function offering(): CourseOffering
    {
        return CourseOffering::firstOrFail();
    }

    private function payload(): array
    {
        $weights = $this->offering()->evaluations()->pluck('weight', 'id')->all();
        $weights[array_key_first($weights)] -= 20;

        return [
            'course_offering_id' => $this->offering()->id,
            'name' => 'Proyecto final',
            'weight' => 20,
            'weights' => $weights,
        ];
    }

    public function test_teacher_can_create_evaluation_then_record_grades_without_losing_existing_scores(): void
    {
        $offering = $this->offering();
        $previousGrades = Grade::orderBy('id')->get()->toArray();
        $payload = $this->payload();

        $response = $this->actingAs($this->teacher())
            ->post(route('teacher.evaluations.store'), $payload);

        $evaluation = $offering->evaluations()->where('name', 'Proyecto final')->firstOrFail();
        $response->assertRedirect(route('teacher.evaluations.index', [
            'curso' => $offering->id,
            'evaluacion' => $evaluation->id,
        ]))->assertSessionHasNoErrors();

        $this->assertSame(4, $evaluation->sort_order);
        $this->assertSame(100, (int) $offering->evaluations()->sum('weight'));
        $this->assertSame($previousGrades, Grade::orderBy('id')->get()->toArray());

        $this->get($response->headers->get('Location'))
            ->assertOk()
            ->assertSee('Proyecto final')
            ->assertSee('Guardar notas');

        $enrollment = $offering->enrollments()->firstOrFail();
        $this->put(route('teacher.evaluations.update', $evaluation), [
            'scores' => [$enrollment->id => 18],
        ])->assertRedirect()->assertSessionHasNoErrors();
        $this->assertDatabaseHas('grades', [
            'evaluation_id' => $evaluation->id,
            'enrollment_id' => $enrollment->id,
            'score' => 18,
        ]);

        $this->get(route('reports.acta', $offering))->assertOk()->assertSee('Proyecto final');
    }

    public function test_creation_form_can_be_opened_for_the_selected_course(): void
    {
        $this->actingAs($this->teacher())
            ->get(route('teacher.evaluations.index', ['curso' => $this->offering()->id, 'agregar' => 1]))
            ->assertOk()
            ->assertSee('Agregar evaluación')
            ->assertSee('Nombre de la evaluación')
            ->assertSee('Guardar evaluación');
    }

    public function test_incorrect_total_is_rejected_and_existing_weights_are_unchanged(): void
    {
        $before = $this->offering()->evaluations()->pluck('weight', 'id')->all();
        $payload = $this->payload();
        $payload['weight'] = 30;
        $url = route('teacher.evaluations.index', ['curso' => $this->offering()->id, 'agregar' => 1]);

        $this->actingAs($this->teacher())->from($url)
            ->post(route('teacher.evaluations.store'), $payload)
            ->assertRedirect($url)
            ->assertSessionHasErrors('weight');

        $this->assertSame($before, $this->offering()->evaluations()->pluck('weight', 'id')->all());
        $this->assertDatabaseMissing('evaluations', ['name' => 'Proyecto final']);
        $this->get($url)->assertOk()->assertSee('sumar 100 %')->assertSee('Guardar evaluación');
    }

    public function test_duplicate_name_is_rejected_even_with_different_case_and_spaces(): void
    {
        $payload = $this->payload();
        $payload['name'] = '  PARCIAL 1  ';

        $this->actingAs($this->teacher())
            ->post(route('teacher.evaluations.store'), $payload)
            ->assertSessionHasErrors('name');
        $this->assertSame(3, $this->offering()->evaluations()->count());
    }

    public function test_weights_from_another_course_cannot_replace_the_current_evaluations(): void
    {
        $payload = $this->payload();
        $weights = $payload['weights'];
        $first = array_key_first($weights);
        $weights[99999] = $weights[$first];
        unset($weights[$first]);
        $payload['weights'] = $weights;

        $this->actingAs($this->teacher())
            ->post(route('teacher.evaluations.store'), $payload)
            ->assertSessionHasErrors('weights');
        $this->assertSame(3, $this->offering()->evaluations()->count());
    }

    public function test_teacher_cannot_create_an_evaluation_for_another_teachers_course(): void
    {
        $other = User::create([
            'username' => 'otro-docente',
            'first_name' => 'Otro',
            'last_name' => 'Docente',
            'email' => 'otro-docente@example.com',
            'password' => 'docente123',
            'status' => User::STATUS_ACTIVE,
        ]);
        $other->roles()->sync([Role::where('slug', 'docente')->value('id')]);

        $this->actingAs($other)->post(route('teacher.evaluations.store'), $this->payload())->assertNotFound();
        $this->assertSame(3, $this->offering()->evaluations()->count());
    }

    public function test_student_cannot_create_evaluations(): void
    {
        $student = User::where('username', '2026002')->firstOrFail();
        $this->actingAs($student)->post(route('teacher.evaluations.store'), $this->payload())->assertForbidden();
        $this->assertSame(3, $this->offering()->evaluations()->count());
    }

    public function test_teacher_without_grading_permission_cannot_create_evaluations(): void
    {
        Role::where('slug', 'docente')->firstOrFail()->permissions()->detach();

        $this->actingAs($this->teacher())
            ->post(route('teacher.evaluations.store'), $this->payload())
            ->assertForbidden();
        $this->assertSame(3, $this->offering()->evaluations()->count());
    }

    public function test_percentage_must_be_a_positive_integer_at_most_one_hundred(): void
    {
        foreach ([0, -1, 101, 2.5] as $weight) {
            $payload = $this->payload();
            $payload['weight'] = $weight;
            $this->actingAs($this->teacher())
                ->post(route('teacher.evaluations.store'), $payload)
                ->assertSessionHasErrors('weight');
        }
        $this->assertSame(3, $this->offering()->evaluations()->count());
    }
}
