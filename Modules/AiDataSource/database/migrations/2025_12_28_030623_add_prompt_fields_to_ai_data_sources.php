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
            $table->text('system_prompt')->nullable()->after('ai_model');
            $table->text('business_context')->nullable()->after('system_prompt');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ai_data_sources', function (Blueprint $table) {
            $table->dropColumn(['system_prompt', 'business_context']);
        });
    }
};
