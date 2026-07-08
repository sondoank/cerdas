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
            $table->string('emenu_template')->default('Template1')->after('kitchen_token');
            $table->string('emenu_primary_color')->default('#f59e0b')->after('emenu_template');
            $table->text('emenu_banner')->nullable()->after('emenu_primary_color');
            $table->boolean('emenu_auto_kitchen')->default(false)->after('emenu_banner');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pos_settings', function (Blueprint $table) {
            $table->dropColumn(['emenu_template', 'emenu_primary_color', 'emenu_banner', 'emenu_auto_kitchen']);
        });
    }
};
