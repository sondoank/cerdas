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
        Schema::create('devices', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id')->nullable();
            $table->integer('server_id')->nullable();
            $table->integer('setting_ai_id')->nullable();
            $table->string('label')->nullable();
            $table->string('name')->nullable();
            $table->string('phone')->nullable();
            $table->string('pic_url')->nullable();
            $table->string('status')->nullable();
            $table->integer('engine_id')->nullable();
            $table->string('exp_date')->nullable();
            $table->integer('exp_status')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('devices');
    }
};
