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
            $table->text('pdf_show_components')->nullable();
            $table->string('pdf_doc_prefix')->default('SLIP/HR/');
            $table->integer('pdf_doc_counter')->default(0);
            $table->decimal('bpjs_kes_pct', 5, 2)->default(1.00);
            $table->decimal('bpjs_tk_pct', 5, 2)->default(2.00);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendance_settings', function (Blueprint $table) {
            //
        });
    }
};
