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
        Schema::table('pos_settings', function (Blueprint $table) {
            $table->boolean('birthday_promo_active')->default(false)->after('tax_percentage');
            $table->string('birthday_promo_type')->default('percent')->after('birthday_promo_active')->comment('percent or fixed');
            $table->integer('birthday_promo_value')->default(0)->after('birthday_promo_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pos_settings', function (Blueprint $table) {
            //
        });
    }
};
