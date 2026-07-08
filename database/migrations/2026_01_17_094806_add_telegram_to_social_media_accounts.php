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
        Schema::table('social_media_accounts', function (Blueprint $table) {
            $table->text('bot_token')->nullable()->after('access_token'); // For Telegram bot token (encrypted)
            $table->string('bot_username')->nullable()->after('bot_token'); // @botusername
            $table->string('bot_name')->nullable()->after('bot_username'); // Bot display name
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('social_media_accounts', function (Blueprint $table) {
            $table->dropColumn(['bot_token', 'bot_username', 'bot_name']);
        });
    }
};
