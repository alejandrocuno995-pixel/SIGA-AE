<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('calificacion', function (Blueprint $t) {
            $t->id('id_calificacion');
            $t->unsignedBigInteger('id_matricula');
            $t->unsignedBigInteger('id_criterio');
            $t->decimal('nota', 4, 2);
            $t->unsignedBigInteger('id_docente');
            $t->unsignedBigInteger('id_estudiante');
            $t->timestamp('fecha_registro')->useCurrent();

            $t->foreign('id_matricula')->references('id_matricula')->on('matricula')->cascadeOnDelete();
            $t->foreign('id_criterio')->references('id_criterio')->on('criterio_evaluacion')->restrictOnDelete();
            $t->foreign('id_docente')->references('id_docente')->on('docente')->restrictOnDelete();
            $t->foreign('id_estudiante')->references('id_estudiante')->on('estudiante')->restrictOnDelete();

            // Una sola nota por matrícula y criterio
            $t->unique(['id_matricula', 'id_criterio']);
        });

        // Escala vigesimal garantizada también en la BD
        DB::statement('ALTER TABLE calificacion ADD CONSTRAINT chk_calificacion_nota CHECK (nota BETWEEN 0 AND 20)');
    }

    public function down(): void
    {
        Schema::dropIfExists('calificacion');
    }
};
