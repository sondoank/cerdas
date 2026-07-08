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
            $table->boolean('enable_lead_rotator')->default(false)->after('berkala_id');
            $table->text('rotator_numbers')->nullable()->after('enable_lead_rotator');
            $table->integer('last_rotator_index')->default(-1)->after('rotator_numbers');
            $table->string('webhook_url')->nullable()->after('last_rotator_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('landingpage_pros', function (Blueprint $table) {
            $table->dropColumn(['enable_lead_rotator', 'rotator_numbers', 'last_rotator_index', 'webhook_url']);
        });
    }
};
