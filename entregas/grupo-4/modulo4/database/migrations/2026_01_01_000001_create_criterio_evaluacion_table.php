<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('criterio_evaluacion', function (Blueprint $t) {
            $t->id('id_criterio');
            $t->unsignedBigInteger('id_carga');
            $t->enum('tipo', ['CAPACIDAD', 'INDICADOR', 'EVALUACION_CONTINUA', 'EVALUACION_FINAL', 'RECUPERACION']);
            $t->string('nombre', 150);
            $t->unsignedTinyInteger('numero_indicador')->nullable();
            $t->unsignedTinyInteger('numero_nota')->nullable();
            $t->decimal('porcentaje', 5, 2)->default(0);
            $t->unsignedSmallInteger('orden')->default(1);
            $t->boolean('es_calificable')->default(true);
            $t->boolean('estado')->default(true);
            $t->timestamps();

            $t->foreign('id_carga')->references('id_carga')->on('carga_lectiva')->cascadeOnDelete();
            $t->index(['id_carga', 'orden']);
        });

        // Integridad a nivel de BD (MySQL 8.0.16+)
        DB::statement('ALTER TABLE criterio_evaluacion ADD CONSTRAINT chk_criterio_porcentaje CHECK (porcentaje BETWEEN 0 AND 100)');
    }

    public function down(): void
    {
        Schema::dropIfExists('criterio_evaluacion');
    }
};
