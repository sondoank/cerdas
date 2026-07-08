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
        Schema::table('pos_carts', function (Blueprint $table) {
            $table->string('discount_type')->default('fixed')->after('discount_amount')->comment('fixed or percent');
            $table->decimal('amount_tendered', 15, 2)->default(0)->after('total');
            $table->decimal('change_amount', 15, 2)->default(0)->after('amount_tendered');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pos_carts', function (Blueprint $table) {
            $table->dropColumn(['discount_type', 'amount_tendered', 'change_amount']);
        });
    }
};
