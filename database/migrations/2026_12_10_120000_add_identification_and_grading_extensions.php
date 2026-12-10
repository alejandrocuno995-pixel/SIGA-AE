<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('academic_code', 30)->nullable()->unique();
        });
        // Los identificadores numéricos de estudiantes ya se utilizaban como códigos.
        DB::table('users')->whereExists(function ($q) {
            $q->selectRaw('1')->from('role_user')->join('roles', 'roles.id', '=', 'role_user.role_id')
                ->whereColumn('role_user.user_id', 'users.id')->where('roles.slug', 'estudiante');
        })->orderBy('id')->each(function ($user) {
            if (ctype_digit($user->username)) {
                DB::table('users')->where('id', $user->id)->update(['academic_code' => $user->username]);
            }
        });
        Schema::table('course_offerings', function (Blueprint $table) {
            $table->date('grading_admin_ends_on')->nullable();
            $table->timestamp('grading_teacher_extended_at')->nullable();
        });
        DB::table('course_offerings')->update(['grading_admin_ends_on' => DB::raw('grading_ends_on')]);
        Schema::create('grading_extension_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_offering_id')->constrained()->cascadeOnDelete();
            $table->foreignId('teacher_id')->constrained('users')->restrictOnDelete();
            $table->date('base_ends_on');
            $table->date('requested_ends_on');
            $table->string('reason', 500);
            $table->string('status', 20)->default('pendiente');
            $table->foreignId('resolved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('resolved_at')->nullable();
            $table->string('admin_comment', 500)->nullable();
            $table->timestamps();
            $table->index(['course_offering_id', 'status']);
        });
        Schema::create('grading_deadline_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_offering_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action', 40);
            $table->date('previous_starts_on')->nullable();
            $table->date('starts_on')->nullable();
            $table->date('previous_ends_on')->nullable();
            $table->date('ends_on')->nullable();
            $table->boolean('was_enabled');
            $table->boolean('is_enabled');
            $table->string('reason', 500);
            $table->timestamps();
        });
        // Restablecer exclusivamente los permisos de los tres perfiles del sistema.
        foreach (['admin', 'docente', 'estudiante'] as $slug) {
            $roleId = DB::table('roles')->where('slug', $slug)->value('id');
            if (! $roleId) {
                continue;
            }
            DB::table('permission_role')->where('role_id', $roleId)->delete();
            $permissions = DB::table('permissions');
            if ($slug === 'docente') {
                $permissions->whereIn('slug', ['cursos.consultar', 'asistencia.registrar', 'faltas.justificar', 'notas.registrar', 'reportes.generar']);
            } elseif ($slug === 'estudiante') {
                continue;
            }
            foreach ($permissions->pluck('id') as $id) {
                DB::table('permission_role')->insert(['role_id' => $roleId, 'permission_id' => $id]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('grading_deadline_events');
        Schema::dropIfExists('grading_extension_requests');
        Schema::table('course_offerings', fn (Blueprint $table) => $table->dropColumn(['grading_admin_ends_on', 'grading_teacher_extended_at']));
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['academic_code']);
            $table->dropColumn('academic_code');
        });
    }
};
