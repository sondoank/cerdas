<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('suppliers', function (Blueprint $table) {
            // Contact Person
            $table->string('contact_person')->nullable()->after('name');
            $table->string('contact_position')->nullable()->after('contact_person');
            $table->string('phone_secondary')->nullable()->after('phone');
            $table->string('whatsapp')->nullable()->after('phone_secondary');
            $table->string('website')->nullable()->after('whatsapp');

            // Business & Legal
            $table->string('supplier_type')->nullable()->after('website'); // manufacturer, distributor, agent, importer
            $table->string('npwp')->nullable()->after('supplier_type');
            $table->string('nib_siup')->nullable()->after('npwp');
            $table->string('city')->nullable()->after('address');
            $table->string('province')->nullable()->after('city');
            $table->string('postal_code')->nullable()->after('province');
            $table->string('country')->default('Indonesia')->after('postal_code');

            // Payment & Finance
            $table->string('bank_name')->nullable()->after('country');
            $table->string('bank_account_number')->nullable()->after('bank_name');
            $table->string('bank_account_name')->nullable()->after('bank_account_number');
            $table->string('payment_terms')->default('net_30')->after('bank_account_name'); // cod, net_7, net_14, net_30, net_60
            $table->decimal('credit_limit', 15, 2)->nullable()->after('payment_terms');

            // CRM
            $table->tinyInteger('rating')->default(0)->after('credit_limit'); // 0-5
            $table->text('product_categories')->nullable()->after('rating'); // JSON
            $table->date('partnership_since')->nullable()->after('product_categories');
            $table->text('internal_notes')->nullable()->after('partnership_since');
        });
    }

    public function down(): void
    {
        Schema::table('suppliers', function (Blueprint $table) {
            $table->dropColumn([
                'contact_person', 'contact_position', 'phone_secondary', 'whatsapp', 'website',
                'supplier_type', 'npwp', 'nib_siup', 'city', 'province', 'postal_code', 'country',
                'bank_name', 'bank_account_number', 'bank_account_name', 'payment_terms', 'credit_limit',
                'rating', 'product_categories', 'partnership_since', 'internal_notes',
            ]);
        });
    }
};

