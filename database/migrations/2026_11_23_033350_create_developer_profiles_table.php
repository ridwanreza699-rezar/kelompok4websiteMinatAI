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
    Schema::create('developer_profiles', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('nim')->nullable();
        $table->string('study_program')->nullable();
        $table->string('photo')->nullable();
        $table->string('role')->nullable();
        $table->text('description')->nullable();
        $table->string('linkedin_url')->nullable();
        $table->string('github_url')->nullable();
        $table->unsignedInteger('display_order')->default(1);
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('developer_profiles');
    }
};
