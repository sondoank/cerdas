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
        Schema::table('attendance_settings', function (Blueprint $table) {
            $table->string('pdf_theme_color', 20)->nullable()->default('#2563eb');
            $table->string('pdf_signature_name')->nullable()->default('Manajemen / HRD');
            $table->string('pdf_footer_text')->nullable()->default('Dokumen slip gaji ini diterbitkan secara otomatis oleh Sistem HRIS. Dokumen ini sah dan tidak memerlukan cap perusahaan.');
            $table->text('wa_template_slip')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendance_settings', function (Blueprint $table) {
            $table->dropColumn(['pdf_theme_color', 'pdf_signature_name', 'pdf_footer_text', 'wa_template_slip']);
        });
    }
};
