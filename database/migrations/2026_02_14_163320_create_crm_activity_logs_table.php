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
        Schema::create('crm_activity_logs', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id');
            $table->integer('device_id')->nullable();
            $table->string('target'); // phone number or category
            $table->text('message');
            $table->string('status')->default('pending'); // pending, sent, failed
            $table->string('type'); // blast, schedule, periodic
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('crm_activity_logs');
    }
};
