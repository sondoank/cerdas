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
        Schema::create('ghost_connections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('admin_api_url');
            $table->text('admin_api_key');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('tumblr_connections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('blog_identifier')->nullable();
            $table->text('consumer_key');
            $table->text('consumer_secret');
            $table->text('token')->nullable();
            $table->text('token_secret')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ghost_connections');
        Schema::dropIfExists('tumblr_connections');
    }
};
