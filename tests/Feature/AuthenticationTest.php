<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_login_screen_is_rendered(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Iniciar sesión')
            ->assertSee('Ingresa con tu cuenta institucional.');
    }

    public function test_user_can_login_with_username(): void
    {
        $this->post('/login', ['login' => 'admin', 'password' => 'admin123'])
            ->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticated();
    }

    public function test_user_can_login_with_email(): void
    {
        $this->post('/login', ['login' => 'ctorres@example.com', 'password' => 'docente123'])
            ->assertRedirect(route('teacher.courses.index'));
    }

    public function test_invalid_credentials_show_an_error(): void
    {
        $this->from('/login')
            ->post('/login', ['login' => 'admin', 'password' => 'incorrecta'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('login');

        $this->assertGuest();
    }

    public function test_blocked_user_cannot_login(): void
    {
        $this->from('/login')
            ->post('/login', ['login' => '2026005', 'password' => 'estudiante123'])
            ->assertSessionHasErrors('login');

        $this->assertGuest();
    }

    public function test_empty_credentials_show_a_validation_message(): void
    {
        $this->from('/login')
            ->post('/login', ['login' => '', 'password' => ''])
            ->assertSessionHasErrors(['login', 'password']);

        $this->get('/login')
            ->assertOk()
            ->assertSee('El campo usuario o correo es obligatorio.');
    }

    public function test_user_with_temporary_password_must_change_it(): void
    {
        $user = User::where('username', '2026003')->firstOrFail();
        $user->update(['must_change_password' => true]);

        $this->post('/login', ['login' => '2026003', 'password' => 'estudiante123'])
            ->assertRedirect(route('password.initial.edit'));

        $this->get('/estudiante')->assertRedirect(route('password.initial.edit'));

        $this->put('/cambiar-contrasena', [
            'current_password' => 'estudiante123',
            'password' => 'nuevaClave2026',
            'password_confirmation' => 'nuevaClave2026',
        ])->assertRedirect(route('home'));

        $this->assertFalse($user->fresh()->must_change_password);
        $this->get('/estudiante')->assertOk();
    }

    public function test_each_role_is_redirected_to_its_panel(): void
    {
        $this->actingAs(User::where('username', 'admin')->first())
            ->get('/')
            ->assertRedirect(route('admin.dashboard'));

        $this->actingAs(User::where('username', 'ctorres')->first())
            ->get('/')
            ->assertRedirect(route('teacher.courses.index'));

        $this->actingAs(User::where('username', '2026002')->first())
            ->get('/')
            ->assertRedirect(route('student.dashboard'));
    }

    public function test_user_can_logout(): void
    {
        $this->actingAs(User::where('username', 'admin')->first())
            ->post('/logout')
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }
}
