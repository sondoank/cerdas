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
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'industry_profile')) {
                $table->string('industry_profile')->nullable()->default('corporate')->after('produk');
            }
            if (!Schema::hasColumn('users', 'industry_sub_profile')) {
                $table->string('industry_sub_profile')->nullable()->after('industry_profile');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['industry_profile', 'industry_sub_profile']);
        });
    }
};
