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
            $table->string('order_channel')->default('dine_in')->after('customer_phone')->comment('dine_in, takeaway, gofood, shopeefood, grabfood, whatsapp');
            $table->string('table_number')->nullable()->after('order_channel');
            $table->text('order_notes')->nullable()->after('items');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pos_carts', function (Blueprint $table) {
            $table->dropColumn(['order_channel', 'table_number', 'order_notes']);
        });
    }
};
