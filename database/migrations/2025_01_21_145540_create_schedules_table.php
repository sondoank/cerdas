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
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id');
            $table->integer('device_id');
            $table->string('type')->nullable();
            $table->text('target')->nullable();
            $table->text('message')->nullable();
            $table->string('file')->nullable();
            $table->string('run_at')->nullable();
            $table->string('delay')->nullable();
            $table->string('jam')->nullable();
            $table->string('status')->nullable();
            $table->string('interval')->nullable();
            $table->timestamp('last_run')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};
