<?php

namespace Tests\Feature;

use App\Models\Enrollment;
use App\Models\Program;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AcademicIntegrityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_editing_an_enrollment_with_grades_must_not_transfer_the_old_history_to_a_new_student(): void
    {
        $enrollment=Enrollment::has('grades')->firstOrFail();
        $student=User::create([
            'username'=>'revision-alumno', 'first_name'=>'Alumno', 'last_name'=>'Revision',
            'email'=>'revision@example.com', 'password'=>'prueba123', 'status'=>User::STATUS_ACTIVE,
        ]);
        $student->roles()->sync([Role::where('slug','estudiante')->value('id')]);
        $oldStudent=$enrollment->student_id;
        $gradeCount=$enrollment->grades()->count();
        $this->actingAs(User::where('username','admin')->firstOrFail())
            ->put(route('admin.academic.enrollments.update',$enrollment),[
                'course_offering_id'=>$enrollment->course_offering_id,
                'student_id'=>$student->id,
            ])->assertRedirect()->assertSessionHasErrors('enrollment');
        $enrollment->refresh();
        $this->assertSame($oldStudent,$enrollment->student_id,
            'La matrícula con '.$gradeCount.' notas pasó a otro alumno, conservando las notas del alumno anterior.');
    }

    public function test_duplicate_program_code_with_lowercase_must_return_validation_instead_of_server_error(): void
    {
        $program=Program::firstOrFail();
        $this->actingAs(User::where('username','admin')->firstOrFail())
            ->post(route('admin.academic.programs.store'),[
                'program_name'=>'Programa de prueba',
                'program_code'=>strtolower($program->code),
            ])->assertSessionHasErrors('program_code');
    }

    public function test_withdrawing_a_student_preserves_their_grades_and_attendance(): void
    {
        $enrollment = Enrollment::has('grades')->has('attendanceRecords')->firstOrFail();
        $grades = $enrollment->grades()->count();
        $attendance = $enrollment->attendanceRecords()->count();
        $this->actingAs(User::where('username', 'admin')->firstOrFail())
            ->delete(route('admin.academic.enrollments.destroy', $enrollment))->assertRedirect();
        $this->assertSame('retirado', $enrollment->fresh()->status);
        $this->assertSame($grades, $enrollment->grades()->count());
        $this->assertSame($attendance, $enrollment->attendanceRecords()->count());
    }

    public function test_program_can_be_created_and_edited_with_normalized_codes(): void
    {
        $this->actingAs(User::where('username', 'admin')->firstOrFail())
            ->post(route('admin.academic.programs.store'), [
                'program_name' => 'Programa nuevo', 'program_code' => ' pn ',
            ])->assertRedirect()->assertSessionHasNoErrors();
        $program = Program::where('code', 'PN')->firstOrFail();
        $this->put(route('admin.academic.programs.update', $program), [
            'program_name' => 'Programa actualizado', 'program_code' => 'pn',
        ])->assertRedirect()->assertSessionHasNoErrors();
        $existing = Program::where('id', '!=', $program->id)->firstOrFail();
        $this->put(route('admin.academic.programs.update', $program), [
            'program_name' => 'Programa actualizado', 'program_code' => strtolower($existing->code),
        ])->assertSessionHasErrors('program_code');
        $this->assertSame('PN', $program->fresh()->code);
    }
}
