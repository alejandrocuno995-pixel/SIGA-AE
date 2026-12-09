<?php

namespace Tests\Feature;

use App\Models\CourseOffering;
use App\Models\Permission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScreensTest extends TestCase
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

    public function test_admin_screens_are_available(): void
    {
        $admin = $this->user('admin');
        $teacher = $this->user('ctorres');
        $offering = CourseOffering::firstOrFail();

        $urls = [
            '/admin',
            '/admin/usuarios',
            '/admin/usuarios?buscar=carla&rol=docente&estado=activo',
            '/admin/usuarios/crear',
            '/admin/usuarios/'.$teacher->id.'/editar',
            '/admin/roles',
            '/admin/roles?rol=1',
            '/admin/configuracion',
            '/admin/asistencia',
            '/admin/evaluaciones',
            '/admin/reportes',
            '/admin/reportes?tipo=boleta&periodo=&estudiante=4',
            '/perfil',
            '/reportes/acta/'.$offering->id,
            '/reportes/asistencia/'.$offering->id,
        ];

        foreach ($urls as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }

    public function test_teacher_screens_are_available(): void
    {
        $teacher = $this->user('ctorres');
        $offering = CourseOffering::firstOrFail();

        $urls = [
            '/docente',
            '/docente/cursos',
            '/docente/asistencia',
            '/docente/evaluaciones',
            '/docente/reportes',
            '/docente/reportes?tipo=acta',
            '/perfil',
            '/reportes/acta/'.$offering->id,
            '/reportes/asistencia/'.$offering->id,
        ];

        foreach ($urls as $url) {
            $this->actingAs($teacher)->get($url)->assertOk();
        }
    }

    public function test_teacher_attendance_interfaces_are_available(): void
    {
        $teacher = $this->user('ctorres');

        $this->actingAs($teacher)
            ->get('/docente/asistencia')
            ->assertOk()
            ->assertSee('Sesiones registradas')
            ->assertSee('Pase de lista')
            ->assertSee('Justificaciones')
            ->assertSee('Consulta individual')
            ->assertSee('Consolidado');

        $this->actingAs($teacher)
            ->get('/docente/asistencia/sesion')
            ->assertOk()
            ->assertSee('Marcar todos presentes')
            ->assertSee('Estado (P / T / FI / FJ)');

        $this->actingAs($teacher)
            ->get('/docente/asistencia/justificacion')
            ->assertOk()
            ->assertSee('Formatos permitidos: PDF, JPG o PNG (máx. 5 MB).');

        $this->actingAs($teacher)
            ->get('/docente/asistencia/consulta-individual')
            ->assertOk()
            ->assertSee('Solo lectura')
            ->assertSee('6.25%')->assertSee('Ana Vargas');

        $this->actingAs($teacher)
            ->get('/docente/asistencia/consolidado')
            ->assertOk()
            ->assertSee('Totales / Promedio del curso')
            ->assertSee('Referencia de columnas para exportación Excel/CSV');
    }

    public function test_student_screens_are_available(): void
    {
        $student = $this->user('2026002');

        foreach (['/estudiante', '/estudiante/asistencia', '/estudiante/notas', '/estudiante/boleta', '/perfil'] as $url) {
            $this->actingAs($student)->get($url)->assertOk();
        }
    }

    public function test_student_dashboard_shows_the_academic_summary(): void
    {
        $this->actingAs($this->user('2026002'))
            ->get('/estudiante')
            ->assertOk()
            ->assertSee('Diego Ramos')
            ->assertSee('Código 2026002')
            ->assertSee('Aprobado')
            ->assertSee('6.25');
    }

    public function test_student_cannot_open_admin_or_teacher_screens(): void
    {
        $student = $this->user('2026002');

        $this->actingAs($student)->get('/admin')->assertForbidden();
        $this->actingAs($student)->get('/admin/usuarios')->assertForbidden();
        $this->actingAs($student)->get('/docente')->assertForbidden();
    }

    public function test_teacher_cannot_open_admin_screens(): void
    {
        $teacher = $this->user('ctorres');

        $this->actingAs($teacher)->get('/admin')->assertForbidden();
        $this->actingAs($teacher)->get('/admin/usuarios')->assertForbidden();
    }

    public function test_student_cannot_read_the_acta_of_a_course(): void
    {
        $offering = CourseOffering::firstOrFail();

        $this->actingAs($this->user('2026002'))
            ->get('/reportes/acta/'.$offering->id)
            ->assertForbidden();
    }

    public function test_student_cannot_read_another_students_report_card(): void
    {
        $other = $this->user('2026002')->currentEnrollments()->firstOrFail();
        $mine = $this->user('2026001')->currentEnrollments()->firstOrFail();

        $this->actingAs($this->user('2026001'))
            ->get('/reportes/boleta/'.$other->id)
            ->assertForbidden();

        $this->actingAs($this->user('2026001'))
            ->get('/reportes/boleta/'.$mine->id)
            ->assertOk();
    }

    public function test_teacher_without_report_permission_cannot_see_reports(): void
    {
        $teacher = $this->user('ctorres');

        $teacher->roles->first()->permissions()
            ->detach(Permission::where('slug', Permission::GENERATE_REPORTS)->value('id'));

        $this->actingAs($teacher->fresh())->get('/docente/reportes')->assertForbidden();
    }
}
