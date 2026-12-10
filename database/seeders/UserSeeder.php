<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Cuentas de demostración del sistema.
     */
    public function run(): void
    {
        $admin = Role::where('slug', 'admin')->firstOrFail();
        $teacher = Role::where('slug', 'docente')->firstOrFail();
        $student = Role::where('slug', 'estudiante')->firstOrFail();

        $users = [
            [
                'username' => 'admin',
                'first_name' => 'Coordinación',
                'last_name' => 'académica',
                'email' => 'admin@example.com',
                'password' => 'admin123',
                'role' => $admin,
            ],
            [
                'username' => 'ctorres',
                'first_name' => 'Carla',
                'last_name' => 'Torres',
                'email' => 'ctorres@example.com',
                'password' => 'docente123',
                'role' => $teacher,
            ],
            [
                'username' => '2026001',
                'first_name' => 'Ana',
                'last_name' => 'Vargas',
                'email' => '2026001@pedropdiaz.edu.pe',
                'password' => 'estudiante123',
                'role' => $student,
            ],
            [
                'username' => '2026002',
                'first_name' => 'Diego',
                'last_name' => 'Ramos',
                'email' => '2026002@pedropdiaz.edu.pe',
                'password' => 'estudiante123',
                'role' => $student,
            ],
            [
                'username' => '2026003',
                'first_name' => 'Lucía',
                'last_name' => 'Mamani',
                'email' => '2026003@pedropdiaz.edu.pe',
                'password' => 'estudiante123',
                'role' => $student,
            ],
            [
                'username' => '2026004',
                'first_name' => 'Luis',
                'last_name' => 'Quispe',
                'email' => '2026004@pedropdiaz.edu.pe',
                'password' => 'estudiante123',
                'role' => $student,
            ],
            [
                'username' => '2026005',
                'first_name' => 'María',
                'last_name' => 'Flores',
                'email' => '2026005@pedropdiaz.edu.pe',
                'password' => 'estudiante123',
                'status' => User::STATUS_BLOCKED,
                'role' => $student,
            ],
        ];

        foreach ($users as $data) {
            $role = $data['role'];
            unset($data['role']);

            if ($role->slug === 'estudiante' && ctype_digit($data['username'])) {
                $data['academic_code'] = $data['username'];
            }

            $user = User::updateOrCreate(
                ['username' => $data['username']],
                $data + ['status' => User::STATUS_ACTIVE]
            );

            $user->roles()->sync([$role->id]);
        }
    }
}
