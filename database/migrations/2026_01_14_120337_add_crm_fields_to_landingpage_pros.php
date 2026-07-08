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
        Schema::table('landingpage_pros', function (Blueprint $table) {
            $table->string('contact_tags')->nullable()->after('webhook_url');
            $table->integer('ai_assistant_id')->nullable()->after('contact_tags');
            $table->string('google_sheet_id')->nullable()->after('ai_assistant_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('landingpage_pros', function (Blueprint $table) {
            $table->dropColumn(['contact_tags', 'ai_assistant_id', 'google_sheet_id']);
        });
    }
};
