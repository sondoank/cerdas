<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('inventory_products', function (Blueprint $table) {
            $table->json('marketplace_links')->nullable()->after('condition')
                ->comment('JSON object: {shopee, tokopedia, lazada, tiktok, bukalapak}');
        });
    }

    public function down(): void
    {
        Schema::table('inventory_products', function (Blueprint $table) {
            $table->dropColumn('marketplace_links');
        });
    }
};
