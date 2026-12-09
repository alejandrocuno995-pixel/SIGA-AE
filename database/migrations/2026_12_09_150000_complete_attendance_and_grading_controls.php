<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attendance_records', function (Blueprint $table) {
            $table->string('justification_document_number', 80)->nullable();
            $table->foreignId('justified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('justified_at')->nullable();
        });
        Schema::table('course_offerings', function (Blueprint $table) {
            $table->boolean('grading_enabled')->default(true);
            $table->date('grading_starts_on')->nullable();
            $table->date('grading_ends_on')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('attendance_records', function (Blueprint $table) {
            $table->dropForeign(['justified_by']);
            $table->dropColumn(['justification_document_number', 'justified_by', 'justified_at']);
        });
        Schema::table('course_offerings', fn (Blueprint $table) => $table->dropColumn(['grading_enabled', 'grading_starts_on', 'grading_ends_on']));
    }
};
