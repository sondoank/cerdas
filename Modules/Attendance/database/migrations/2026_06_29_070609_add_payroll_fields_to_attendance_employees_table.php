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
        Schema::table('attendance_employees', function (Blueprint $table) {
            if (!Schema::hasColumn('attendance_employees', 'ptkp_status')) {
                $table->string('ptkp_status', 10)->nullable()->after('npwp');
            }
            if (!Schema::hasColumn('attendance_employees', 'bank_name')) {
                $table->string('bank_name', 50)->nullable()->after('kasbon_balance');
            }
            if (!Schema::hasColumn('attendance_employees', 'bank_account_no')) {
                $table->string('bank_account_no', 50)->nullable()->after('bank_name');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendance_employees', function (Blueprint $table) {
            $table->dropColumn(['ptkp_status', 'bank_name', 'bank_account_no']);
        });
    }
};
