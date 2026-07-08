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
        Schema::table('attendance_settings', function (Blueprint $table) {
            $table->boolean('wa_route_to_parent')->default(false)->after('wa_template_pulang_telat');
            $table->boolean('qr_anti_proxy')->default(false)->after('wa_route_to_parent');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendance_settings', function (Blueprint $table) {
            $table->dropColumn(['wa_route_to_parent', 'qr_anti_proxy']);
        });
    }
};
