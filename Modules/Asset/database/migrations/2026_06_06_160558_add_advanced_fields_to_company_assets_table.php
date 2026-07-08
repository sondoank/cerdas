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
        Schema::table('company_assets', function (Blueprint $table) {
            $table->integer('warranty_months')->default(0)->after('purchase_date');
            $table->timestamp('last_audited_at')->nullable()->after('receipt_path');
            $table->string('audit_status')->nullable()->after('last_audited_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('company_assets', function (Blueprint $table) {
            $table->dropColumn(['warranty_months', 'last_audited_at', 'audit_status']);
        });
    }
};
