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
            $table->boolean('access_pos')->default(true)->after('industry_profile');
            $table->boolean('access_calculator')->default(true)->after('access_pos');
            $table->boolean('access_attendance')->default(true)->after('access_calculator');
            $table->boolean('access_hrd_payroll')->default(true)->after('access_attendance');
            $table->boolean('access_finance')->default(true)->after('access_hrd_payroll');
            $table->boolean('access_inventory')->default(true)->after('access_finance');
            $table->boolean('access_crm')->default(true)->after('access_inventory');
            $table->boolean('access_ams')->default(true)->after('access_crm');
            $table->boolean('access_apk')->default(true)->after('access_ams');
            $table->boolean('access_wom')->default(true)->after('access_apk');
            $table->boolean('access_seo')->default(true)->after('access_wom');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'access_pos',
                'access_calculator',
                'access_attendance',
                'access_hrd_payroll',
                'access_finance',
                'access_inventory',
                'access_crm',
                'access_ams',
                'access_apk',
                'access_wom',
                'access_seo'
            ]);
        });
    }
};
