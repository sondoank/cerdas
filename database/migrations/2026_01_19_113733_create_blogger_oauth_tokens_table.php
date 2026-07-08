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
        Schema::create('blogger_oauth_tokens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('blog_id'); // Selected blog ID
            $table->string('blog_name')->nullable(); // Blog name for display
            $table->string('blog_url')->nullable(); // Blog URL
            $table->text('access_token');
            $table->text('refresh_token');
            $table->integer('expires_in'); // Seconds
            $table->timestamp('token_expires_at');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blogger_oauth_tokens');
    }
};
