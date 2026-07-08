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
            if (!Schema::hasColumn('users', 'otp_template_id')) {
                $table->unsignedBigInteger('otp_template_id')->nullable()->after('otp_device_id');
            }
            if (!Schema::hasColumn('users', 'otp_template_name')) {
                $table->string('otp_template_name')->nullable()->after('otp_template_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['otp_template_id', 'otp_template_name']);
        });
    }
};
