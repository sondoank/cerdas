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
        Schema::create('meta_webhook_logs', function (Blueprint $row) {
            $row->id();
            $row->unsignedBigInteger('user_id')->nullable();
            $row->string('type'); // status_update, incoming_message, etc
            $row->json('payload');
            $row->string('meta_id')->nullable(); // message_id or other meta identifier
            $row->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('meta_webhook_logs');
    }
};
