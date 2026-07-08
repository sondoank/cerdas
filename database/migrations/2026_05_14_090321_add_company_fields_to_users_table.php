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
            if (!Schema::hasColumn('users', 'company_name')) {
                $table->string('company_name')->nullable()->after('name');
            }
            if (!Schema::hasColumn('users', 'position')) {
                $table->string('position')->nullable()->after('company_name');
            }
            if (!Schema::hasColumn('users', 'industry')) {
                $table->string('industry')->nullable()->after('position');
            }
            if (!Schema::hasColumn('users', 'website')) {
                $table->string('website')->nullable()->after('industry');
            }
            if (!Schema::hasColumn('users', 'alamat')) {
                $table->text('alamat')->nullable()->after('website');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['company_name', 'position', 'industry', 'website', 'alamat']);
        });
    }
};
