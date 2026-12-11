
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('itineraries', function (Blueprint $table) {
            $table->id();

            $table->foreignId('program_id')
                ->constrained('programs')
                ->cascadeOnDelete();

            $table->foreignId('course_id')
                ->constrained('courses')
                ->cascadeOnDelete();

            $table->string('semester', 10);
            $table->unsignedSmallInteger('position')->default(1);

            $table->timestamps();

            $table->unique(
                ['program_id', 'course_id'],
                'itineraries_program_course_unique'
            );

            $table->index(['program_id', 'semester']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('itineraries');
    }
};
