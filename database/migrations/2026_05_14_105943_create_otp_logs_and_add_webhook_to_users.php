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
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'webhook_url')) {
                $table->string('webhook_url')->nullable()->after('api_key');
            }
        });

        Schema::create('otp_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('device_id')->nullable();
            $table->string('phone');
            $table->string('otp_code')->nullable();
            $table->text('message')->nullable();
            $table->integer('status')->default(0); // 0: pending, 1: sent, 2: failed
            $table->text('error_log')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('otp_logs');
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('webhook_url');
        });
    }
};
