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
        Schema::create('hr_settings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index();
            $table->string('nip_label')->nullable()->default('NIP/NIK');
            $table->decimal('bpjs_kes_pct', 5, 2)->nullable()->default(1.00);
            $table->decimal('bpjs_tk_pct', 5, 2)->nullable()->default(2.00);
            $table->string('pdf_theme_color')->nullable()->default('#2563eb');
            $table->string('pdf_signature_name')->nullable()->default('Manajemen / HRD');
            $table->text('pdf_footer_text')->nullable();
            $table->text('pdf_kop_surat')->nullable();
            $table->json('pdf_show_components')->nullable();
            $table->string('pdf_doc_prefix')->nullable()->default('SLIP/HR/');
            $table->text('wa_template_slip')->nullable();
            $table->timestamps();
        });

        // Copy existing data from attendance_settings
        $oldSettings = \Illuminate\Support\Facades\DB::table('attendance_settings')->get();
        foreach ($oldSettings as $old) {
            \Illuminate\Support\Facades\DB::table('hr_settings')->insert([
                'user_id' => $old->user_id,
                'nip_label' => $old->nip_label ?? 'NIP/NIK',
                'bpjs_kes_pct' => $old->bpjs_kes_pct ?? 1.00,
                'bpjs_tk_pct' => $old->bpjs_tk_pct ?? 2.00,
                'pdf_theme_color' => $old->pdf_theme_color ?? '#2563eb',
                'pdf_signature_name' => $old->pdf_signature_name ?? 'Manajemen / HRD',
                'pdf_footer_text' => $old->pdf_footer_text ?? 'Dokumen slip gaji ini diterbitkan secara otomatis.',
                'pdf_kop_surat' => $old->pdf_kop_surat,
                'pdf_show_components' => json_encode(['lembur' => true, 'denda_telat' => true, 'denda_mangkir' => true, 'bonus_kpi' => true, 'bpjs_kes' => false, 'bpjs_tk' => false]),
                'pdf_doc_prefix' => $old->pdf_doc_prefix ?? 'SLIP/HR/',
                'wa_template_slip' => $old->wa_template_slip,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
        
        // Remove columns from attendance_settings to enforce decoupling
        if (Schema::hasColumns('attendance_settings', ['nip_label', 'bpjs_kes_pct', 'pdf_theme_color', 'wa_template_slip'])) {
            Schema::table('attendance_settings', function (Blueprint $table) {
                $table->dropColumn([
                    'nip_label',
                    'bpjs_kes_pct',
                    'bpjs_tk_pct',
                    'pdf_theme_color',
                    'pdf_signature_name',
                    'pdf_footer_text',
                    'pdf_kop_surat',
                    'pdf_doc_prefix',
                    'wa_template_slip'
                ]);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hr_settings');
    }
};
