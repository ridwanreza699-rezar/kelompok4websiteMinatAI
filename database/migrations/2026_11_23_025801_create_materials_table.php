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
    Schema::create('materials', function (Blueprint $table) {
        $table->id();

        $table->foreignId('teacher_id')
              ->constrained('users')
              ->cascadeOnDelete();

        $table->foreignId('class_id')
              ->nullable()
              ->constrained('classes')
              ->nullOnDelete();

        $table->string('title');
        $table->text('description')->nullable();
        $table->longText('content')->nullable();
        $table->string('subject')->default('Informatika');
        $table->string('topic')->nullable();
        $table->boolean('is_published')->default(false);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('materials');
    }
};
