<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('purchase_orders', function (Blueprint $table) {
            $table->string('status')->default('draft')->change();
            $table->string('invoice_file')->nullable()->after('notes');
            $table->string('surat_jalan_file')->nullable()->after('invoice_file');
        });

        Schema::table('suppliers', function (Blueprint $table) {
            $table->string('npwp_file')->nullable()->after('nib_siup');
            $table->string('siup_file')->nullable()->after('npwp_file');
        });
    }

    public function down(): void
    {
        Schema::table('purchase_orders', function (Blueprint $table) {
            $table->dropColumn(['invoice_file', 'surat_jalan_file']);
        });

        Schema::table('suppliers', function (Blueprint $table) {
            $table->dropColumn(['npwp_file', 'siup_file']);
        });
    }
};
