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
    Schema::create('interest_results', function (Blueprint $table) {
        $table->id();
        $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
        $table->foreignId('survey_id')->constrained('interest_surveys')->cascadeOnDelete();
        $table->decimal('total_score', 8, 2)->default(0);
        $table->decimal('percentage', 5, 2)->default(0);
        $table->string('category');
        $table->text('analysis')->nullable();
        $table->timestamps();

        $table->unique(['student_id', 'survey_id']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('interest_results');
    }
};
