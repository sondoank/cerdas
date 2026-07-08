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
        $tables = [
            'suppliers',
            'purchase_orders',
            'purchase_order_items',
            'goods_receipts',
            'goods_receipt_items'
        ];

        foreach ($tables as $table) {
            if (Schema::hasTable($table)) {
                Schema::table($table, function (Blueprint $tableBlueprint) use ($table) {
                    if (!Schema::hasColumn($table, 'user_id')) {
                        $tableBlueprint->foreignId('user_id')->nullable()->after('id')->constrained('users')->onDelete('cascade');
                    }
                });

                // Assign existing records to Super Admin (User ID = 1)
                \Illuminate\Support\Facades\DB::table($table)->whereNull('user_id')->update(['user_id' => 1]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $tables = [
            'suppliers',
            'purchase_orders',
            'purchase_order_items',
            'goods_receipts',
            'goods_receipt_items'
        ];

        foreach ($tables as $table) {
            if (Schema::hasTable($table)) {
                Schema::table($table, function (Blueprint $tableBlueprint) use ($table) {
                    if (Schema::hasColumn($table, 'user_id')) {
                        $tableBlueprint->dropForeign(['user_id']);
                        $tableBlueprint->dropColumn('user_id');
                    }
                });
            }
        }
    }
};
