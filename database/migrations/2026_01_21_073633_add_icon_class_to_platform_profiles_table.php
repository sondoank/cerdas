<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('platform_profiles', function (Blueprint $table) {
            $table->string('icon_class', 100)->nullable()->after('platform_name');
        });
    }

    public function down(): void
    {
        Schema::table('platform_profiles', function (Blueprint $table) {
            $table->dropColumn('icon_class');
        });
    }
};
