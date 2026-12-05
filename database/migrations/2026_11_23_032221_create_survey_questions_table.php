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
    Schema::create('survey_questions', function (Blueprint $table) {
        $table->id();
        $table->foreignId('survey_id')->constrained('interest_surveys')->cascadeOnDelete();
        $table->text('question');
        $table->string('category')->nullable();
        $table->unsignedInteger('question_order')->default(1);
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('survey_questions');
    }
};
