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
            $table->boolean('enable_auto_reply')->default(false)->after('status');
            $table->text('auto_reply_message')->nullable()->after('enable_auto_reply');
            $table->string('berkala_id')->nullable()->after('auto_reply_message');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('landingpage_pros', function (Blueprint $table) {
            $table->dropColumn(['enable_auto_reply', 'auto_reply_message', 'berkala_id']);
        });
    }
};
