<?php

namespace Tests\Feature;

use App\Models\CourseOffering;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportsTest extends TestCase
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

    public function test_acta_pdf_is_downloaded(): void
    {
        $offering = CourseOffering::firstOrFail();

        $response = $this->actingAs($this->user('ctorres'))
            ->get(route('reports.acta.pdf', $offering));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
    }

    public function test_report_card_pdf_is_downloaded(): void
    {
        $enrollment = $this->user('2026002')->currentEnrollments()->firstOrFail();

        $response = $this->actingAs($this->user('2026002'))
            ->get(route('reports.boleta.pdf', $enrollment));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
    }

    public function test_attendance_report_can_be_downloaded_as_excel(): void
    {
        $offering = CourseOffering::firstOrFail();

        $response = $this->actingAs($this->user('ctorres'))
            ->get(route('reports.attendance.export', [$offering, 'excel']));

        $response->assertOk();
        $response->assertDownload('asistencia-base-de-datos-2026-ii.xlsx');
    }

    public function test_attendance_report_can_be_downloaded_as_csv(): void
    {
        $offering = CourseOffering::firstOrFail();

        $response = $this->actingAs($this->user('ctorres'))
            ->get(route('reports.attendance.export', [$offering, 'csv']));

        $response->assertOk();
        $response->assertDownload('asistencia-base-de-datos-2026-ii.csv');

        $content = $response->streamedContent();

        $this->assertStringContainsString('Código;Estudiante;P;T;FI;FJ', $content);
        $this->assertStringContainsString('2026004', $content);
    }

    public function test_attendance_export_is_limited_to_the_teacher_own_courses(): void
    {
        $teacher = $this->user('ctorres');
        $other = User::create([
            'username' => 'jperez',
            'first_name' => 'Juan',
            'last_name' => 'Pérez',
            'email' => 'jperez@example.com',
            'password' => 'docente123',
            'status' => User::STATUS_ACTIVE,
        ]);
        $other->roles()->sync([\App\Models\Role::where('slug', 'docente')->value('id')]);

        $offering = CourseOffering::firstOrFail();

        $this->actingAs($other)
            ->get(route('reports.attendance.export', [$offering, 'csv']))
            ->assertForbidden();

        $this->actingAs($teacher)
            ->get(route('reports.attendance.export', [$offering, 'csv']))
            ->assertOk();
    }

    public function test_report_center_lists_the_generated_reports(): void
    {
        $this->actingAs($this->user('admin'))
            ->get('/admin/reportes')
            ->assertOk()
            ->assertSee('Acta de evaluación')
            ->assertSee('Boleta individual')
            ->assertSee('Reporte de asistencia');
    }

    public function test_attendance_report_page_shows_the_consolidated_data(): void
    {
        $offering = CourseOffering::firstOrFail();

        $this->actingAs($this->user('ctorres'))
            ->get(route('reports.attendance', $offering))
            ->assertOk()
            ->assertSeeText('16 sesiones registradas')
            ->assertSee('31.25')
            ->assertSee('DPI')
            ->assertSee('Descargar Excel')
            ->assertSee('Descargar CSV');
    }
}
