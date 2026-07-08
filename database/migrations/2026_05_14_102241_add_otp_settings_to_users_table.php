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
            if (!Schema::hasColumn('users', 'api_key')) {
                $table->string('api_key')->nullable()->unique()->after('remember_token');
            }
            if (!Schema::hasColumn('users', 'otp_device_id')) {
                $table->unsignedBigInteger('otp_device_id')->nullable()->after('api_key');
            }
            if (!Schema::hasColumn('users', 'otp_rate_limit')) {
                $table->integer('otp_rate_limit')->default(5)->after('otp_device_id');
            }
            if (!Schema::hasColumn('users', 'otp_expiry')) {
                $table->integer('otp_expiry')->default(5)->after('otp_rate_limit');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['api_key', 'otp_device_id', 'otp_rate_limit', 'otp_expiry']);
        });
    }
};
