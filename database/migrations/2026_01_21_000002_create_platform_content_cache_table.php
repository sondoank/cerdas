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
        Schema::create('platform_content_cache', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id')->comment('Reference to products table');
            $table->string('platform_key', 50)->comment('Platform identifier');
            $table->string('adapted_title')->nullable()->comment('AI-generated title for this platform');
            $table->text('adapted_description')->nullable()->comment('AI-generated description for this platform');
            $table->json('adapted_metadata')->nullable()->comment('Additional metadata (hashtags, keywords, etc)');
            $table->timestamp('generated_at')->useCurrent()->comment('When content was generated');
            $table->timestamp('expires_at')->nullable()->comment('Cache expiration time');
            
            // Indexes (no foreign key to avoid dependency issues)
            $table->index(['product_id', 'platform_key']);
            $table->index('expires_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('platform_content_cache');
    }
};
