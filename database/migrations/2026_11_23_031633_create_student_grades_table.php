<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('student_grades', function (Blueprint $table) {
        $table->id();
        $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
        $table->foreignId('teacher_id')->nullable()->constrained('users')->nullOnDelete();
        $table->foreignId('quiz_id')->nullable()->constrained('quizzes')->nullOnDelete();
        $table->string('assessment_name');
        $table->decimal('score', 5, 2)->default(0);
        $table->decimal('max_score', 5, 2)->default(100);
        $table->text('notes')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_grades');
    }
};
