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
        Schema::table('berkala', function (Blueprint $table) {
            $table->string('sending_mode')->default('cloud')->after('status')->comment('cloud: Server, mobile: APK');
        });

        Schema::table('schedules', function (Blueprint $table) {
            $table->string('sending_mode')->default('cloud')->after('status')->comment('cloud: Server, mobile: APK');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('berkala', function (Blueprint $table) {
            $table->dropColumn('sending_mode');
        });

        Schema::table('schedules', function (Blueprint $table) {
            $table->dropColumn('sending_mode');
        });
    }
};
