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
            $table->string('wa_autoreply_keyword')->nullable()->default('slip gaji,minta gaji,slip,gaji');
            $table->text('wa_autoreply_success')->nullable();
            $table->text('wa_autoreply_failed')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('hr_settings', function (Blueprint $table) {
            $table->dropColumn(['wa_autoreply_keyword', 'wa_autoreply_success', 'wa_autoreply_failed']);
        });
    }
};
