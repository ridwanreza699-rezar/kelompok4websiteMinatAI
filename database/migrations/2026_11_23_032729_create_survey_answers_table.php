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
    Schema::create('survey_answers', function (Blueprint $table) {
        $table->id();
        $table->foreignId('survey_id')->constrained('interest_surveys')->cascadeOnDelete();
        $table->foreignId('question_id')->constrained('survey_questions')->cascadeOnDelete();
        $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
        $table->unsignedTinyInteger('answer_value');
        $table->timestamps();

        $table->unique(['question_id', 'student_id']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('survey_answers');
    }
};
