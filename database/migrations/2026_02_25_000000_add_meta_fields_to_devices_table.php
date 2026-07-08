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
        Schema::table('devices', function (Blueprint $blueprint) {
            $blueprint->string('provider')->default('automation')->after('id');
            $blueprint->string('meta_phone_number_id')->nullable()->after('provider');
            $blueprint->string('meta_waba_id')->nullable()->after('meta_phone_number_id');
            $blueprint->text('meta_access_token')->nullable()->after('meta_waba_id');
            $blueprint->string('meta_verify_token')->nullable()->after('meta_access_token');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('devices', function (Blueprint $blueprint) {
            $blueprint->dropColumn([
                'provider',
                'meta_phone_number_id',
                'meta_waba_id',
                'meta_access_token',
                'meta_verify_token'
            ]);
        });
    }
};
