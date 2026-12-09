<?php

namespace Tests\Feature;

use App\Models\AttendanceRecord;
use App\Models\CourseOffering;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GroupThreeIntegrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->actingAs(User::where('username', 'ctorres')->firstOrFail());
    }

    public function test_all_group_three_screens_use_actual_students_and_course_records(): void
    {
        foreach (['session', 'justification.form', 'individual', 'consolidated'] as $name) {
            $this->get(route('teacher.attendance.'.$name))->assertOk()
                ->assertSee('Base de Datos')->assertDontSee('Lozano Hancco')->assertDontSee('20251118');
        }
        $this->get(route('teacher.attendance.session'))->assertSee('Ana Vargas')->assertSee('Diego Ramos');
        $this->get(route('teacher.attendance.consolidated'))->assertSee('31.25%')->assertSee('5 estudiantes');
    }

    public function test_new_pages_reject_foreign_course_record_and_enrollment_identifiers(): void
    {
        foreach (['session', 'justification.form', 'individual', 'consolidated'] as $name) {
            $this->get(route('teacher.attendance.'.$name, ['curso' => 99999]))->assertNotFound();
        }
        $this->get(route('teacher.attendance.justification.form', ['falta' => 99999]))->assertNotFound();
        $this->get(route('teacher.attendance.individual', ['matricula' => 99999]))->assertNotFound();
        $this->get(route('teacher.attendance.session', ['sesion' => 99999]))->assertNotFound();
        $other = User::create(['username' => 'otro-docente', 'first_name' => 'Otro', 'last_name' => 'Docente',
            'email' => 'otro@example.test', 'password' => 'prueba123', 'status' => 'activo']);
        $other->roles()->attach(Role::where('slug', 'docente')->value('id'));
        $this->actingAs($other)->get(route('teacher.attendance.session', ['curso' => CourseOffering::firstOrFail()->id]))->assertNotFound();
    }

    public function test_justification_upload_is_private_and_only_accessible_to_authorized_people(): void
    {
        Storage::fake('local');
        $record = AttendanceRecord::where('status', 'FI')->firstOrFail();
        $this->put(route('teacher.attendance.justify', $record), [
            'justification' => 'Sustento presentado', 'justification_document_number' => 'DOC-2026-01',
            'attachment' => UploadedFile::fake()->create('sustento.pdf', 25, 'application/pdf'),
        ])->assertRedirect()->assertSessionHasNoErrors();
        $record->refresh();
        $this->assertSame('FJ', $record->status);
        Storage::disk('local')->assertExists($record->justification_attachment_path);
        $this->get(route('attendance.attachment', $record))->assertOk()->assertHeader('x-content-type-options', 'nosniff');
        $this->actingAs($record->enrollment->student)->get(route('attendance.attachment', $record))->assertOk();
        $foreign = User::whereHas('roles', fn ($q) => $q->where('slug', 'estudiante'))
            ->whereKeyNot($record->enrollment->student_id)->firstOrFail();
        $this->actingAs($foreign)->get(route('attendance.attachment', $record))->assertForbidden();
    }

    public function test_invalid_and_oversized_attachments_do_not_change_the_absence(): void
    {
        Storage::fake('local');
        $record = AttendanceRecord::where('status', 'FI')->firstOrFail();
        foreach ([UploadedFile::fake()->create('script.html', 5, 'text/html'),
            UploadedFile::fake()->create('grande.pdf', 6000, 'application/pdf')] as $file) {
            $this->putJson(route('teacher.attendance.justify', $record), [
                'justification' => 'Sustento', 'justification_document_number' => 'DOC-1', 'attachment' => $file,
            ])->assertUnprocessable()->assertJsonValidationErrors('attachment');
        }
        $this->assertSame('FI', $record->fresh()->status);
        $this->assertEmpty(Storage::disk('local')->allFiles());
    }

    public function test_teacher_without_courses_sees_empty_interfaces(): void
    {
        CourseOffering::query()->update(['teacher_id' => User::where('username', 'admin')->value('id')]);
        foreach (['session', 'justification.form', 'individual', 'consolidated'] as $name) {
            $this->get(route('teacher.attendance.'.$name))->assertOk()->assertSee('No tienes cursos asignados');
        }
    }
}
