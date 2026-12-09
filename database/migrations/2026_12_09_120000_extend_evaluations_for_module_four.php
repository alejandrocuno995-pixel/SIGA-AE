<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('evaluations', function (Blueprint $table) {
            $table->decimal('weight', 5, 2)->change();
            $table->unsignedSmallInteger('sort_order')->default(1)->change();
            $table->string('type', 30)->default('EVALUACION_CONTINUA');
            $table->unsignedTinyInteger('indicator_number')->nullable();
            $table->unsignedTinyInteger('grade_number')->nullable();
            $table->boolean('is_gradable')->default(true);
            $table->boolean('is_active')->default(true);
        });
    }

    public function down(): void
    {
        Schema::table('evaluations', function (Blueprint $table) {
            $table->dropColumn(['type', 'indicator_number', 'grade_number', 'is_gradable', 'is_active']);
        });
    }
};
