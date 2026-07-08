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
            $table->string('kitchen_status')->default('pending')->after('status');
        });

        Schema::table('pos_settings', function (Blueprint $table) {
            $table->string('kitchen_token')->nullable()->after('receipt_template');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pos_carts', function (Blueprint $table) {
            $table->dropColumn('kitchen_status');
        });

        Schema::table('pos_settings', function (Blueprint $table) {
            $table->dropColumn('kitchen_token');
        });
    }
};
