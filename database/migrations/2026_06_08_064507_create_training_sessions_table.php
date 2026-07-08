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
        Schema::create('training_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('zoom_link');
            $table->string('zoom_meeting_id')->nullable();
            $table->string('zoom_password')->nullable();
            $table->dateTime('scheduled_at');
            $table->integer('duration_minutes')->default(90);
            $table->boolean('is_active')->default(true);
            $table->string('banner_image')->nullable();
            $table->string('host_name')->nullable()->default('Tim AIWhat');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('training_sessions');
    }
};
