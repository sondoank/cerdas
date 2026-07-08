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
        Schema::create('ai_data_sources', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->text('openai_api_key')->nullable(); // Will be encrypted
            $table->string('ai_model')->default('gpt-4o-mini');
            $table->string('file_path')->nullable(); // Path to uploaded Excel/PDF
            $table->text('prompt_additional')->nullable(); // Extracted context from file
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ai_data_sources');
    }
};
