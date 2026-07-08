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
        Schema::table('inventory_suppliers', function (Blueprint $table) {
            $table->string('pic_phone')->nullable();
            $table->string('salutation')->nullable();
            $table->string('nickname')->nullable();
            $table->string('payment_type')->nullable();
            $table->integer('term_days')->nullable();
            $table->string('bank_name')->nullable();
            $table->string('bank_account')->nullable();
            $table->string('bank_account_name')->nullable();
            $table->string('tax_id')->nullable();
            $table->string('supplier_category')->nullable();
            $table->integer('lead_time_days')->nullable();
            $table->text('notes')->nullable();
            $table->string('document_file')->nullable();
            
            $table->char('province_id', 2)->collation('utf8_unicode_ci')->nullable();
            $table->char('city_id', 4)->collation('utf8_unicode_ci')->nullable();
            $table->char('district_id', 7)->collation('utf8_unicode_ci')->nullable();

            $table->foreign('province_id')->references('id')->on('provinsis')->onDelete('set null');
            $table->foreign('city_id')->references('id')->on('kabupatens')->onDelete('set null');
            $table->foreign('district_id')->references('id')->on('kecamatans')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inventory_suppliers', function (Blueprint $table) {
            $table->dropForeign(['province_id']);
            $table->dropForeign(['city_id']);
            $table->dropForeign(['district_id']);
            $table->dropColumn([
                'pic_phone', 'salutation', 'nickname', 'payment_type', 'term_days',
                'bank_name', 'bank_account', 'bank_account_name', 'tax_id',
                'supplier_category', 'lead_time_days', 'notes', 'document_file',
                'province_id', 'city_id', 'district_id'
            ]);
        });
    }
};
