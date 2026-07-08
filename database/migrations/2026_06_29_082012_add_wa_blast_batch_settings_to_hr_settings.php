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
        Schema::table('hr_settings', function (Blueprint $table) {
            $table->dropColumn('wa_blast_pause');
            $table->integer('wa_blast_interval_min')->default(30)->after('wa_template_slip');
            $table->integer('wa_blast_interval_max')->default(60)->after('wa_blast_interval_min');
            $table->integer('wa_blast_pause_batch')->default(10)->after('wa_blast_interval_max');
            $table->integer('wa_blast_pause_duration')->default(120)->after('wa_blast_pause_batch');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('hr_settings', function (Blueprint $table) {
            $table->dropColumn(['wa_blast_interval_min', 'wa_blast_interval_max', 'wa_blast_pause_batch', 'wa_blast_pause_duration']);
            $table->integer('wa_blast_pause')->default(5)->after('wa_template_slip');
        });
    }
};
