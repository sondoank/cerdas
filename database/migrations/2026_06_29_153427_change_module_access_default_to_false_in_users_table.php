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
            $table->boolean('access_pos')->default(false)->change();
            $table->boolean('access_toko_pintar')->default(false)->change();
            $table->boolean('access_calculator')->default(false)->change();
            $table->boolean('access_attendance')->default(false)->change();
            $table->boolean('access_hrd_payroll')->default(false)->change();
            $table->boolean('access_finance')->default(false)->change();
            $table->boolean('access_manajemen_aset')->default(false)->change();
            $table->boolean('access_inventory')->default(false)->change();
            $table->boolean('access_crm')->default(false)->change();
            $table->boolean('access_ams')->default(false)->change();
            $table->boolean('access_apk')->default(false)->change();
            $table->boolean('access_wom')->default(false)->change();
            $table->boolean('access_seo')->default(false)->change();
            $table->boolean('access_sosial_media')->default(false)->change();
            $table->boolean('access_local_seo')->default(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('access_pos')->default(true)->change();
            $table->boolean('access_toko_pintar')->default(true)->change();
            $table->boolean('access_calculator')->default(true)->change();
            $table->boolean('access_attendance')->default(true)->change();
            $table->boolean('access_hrd_payroll')->default(true)->change();
            $table->boolean('access_finance')->default(true)->change();
            $table->boolean('access_manajemen_aset')->default(true)->change();
            $table->boolean('access_inventory')->default(true)->change();
            $table->boolean('access_crm')->default(true)->change();
            $table->boolean('access_ams')->default(true)->change();
            $table->boolean('access_apk')->default(true)->change();
            $table->boolean('access_wom')->default(true)->change();
            $table->boolean('access_seo')->default(true)->change();
            $table->boolean('access_sosial_media')->default(true)->change();
            $table->boolean('access_local_seo')->default(true)->change();
        });
    }
};
