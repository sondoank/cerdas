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
            $table->foreignId('industry_category_id')->nullable()->constrained('industry_categories')->nullOnDelete();
            $table->foreignId('industry_subcategory_id')->nullable()->constrained('industry_subcategories')->nullOnDelete();
            $table->integer('industry_profile_change_count')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['industry_category_id']);
            $table->dropForeign(['industry_subcategory_id']);
            $table->dropColumn(['industry_category_id', 'industry_subcategory_id', 'industry_profile_change_count']);
        });
    }
};
