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
        Schema::table('ai_data_sources', function (Blueprint $table) {
            $table->string('source_type')->nullable()->after('google_sheet_url');
            $table->timestamp('last_synced_at')->nullable()->after('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ai_data_sources', function (Blueprint $table) {
            $table->dropColumn(['source_type', 'last_synced_at']);
        });
    }
};
