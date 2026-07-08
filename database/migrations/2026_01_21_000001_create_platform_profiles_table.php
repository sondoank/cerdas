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
        Schema::create('platform_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('platform_key', 50)->unique()->comment('Unique identifier: olx, medium, linkedin, etc');
            $table->string('platform_name', 100)->comment('Display name');
            $table->enum('platform_type', ['marketplace', 'blog', 'social', 'document'])->comment('Platform category');
            $table->enum('integration_method', ['api', 'extension', 'hybrid'])->comment('How to integrate');
            $table->boolean('is_active')->default(true)->comment('Enable/disable platform');
            
            // Content Rules (JSON)
            $table->json('content_rules')->comment('Rules for content adaptation (title_max, description_max, tone, etc)');
            
            // Field Mapping (JSON) - For Extension-based platforms
            $table->json('field_mapping')->nullable()->comment('CSS selectors and field configurations for form filling');
            
            // Category Mapping (JSON)
            $table->json('category_mapping')->nullable()->comment('Product category to platform category mapping');
            
            // AI Prompt Template
            $table->text('ai_prompt_template')->nullable()->comment('Template for AI content generation');
            
            // API Configuration (if applicable)
            $table->json('api_config')->nullable()->comment('API credentials and endpoints');
            
            $table->timestamps();
            
            // Indexes
            $table->index('platform_type');
            $table->index('integration_method');
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('platform_profiles');
    }
};
