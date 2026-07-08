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
        Schema::table('users', function (Blueprint $code) {
            if (!Schema::hasColumn('users', 'avatar')) {
                $code->string('avatar')->nullable()->after('email');
            }
            if (!Schema::hasColumn('users', 'company_logo')) {
                $code->string('company_logo')->nullable()->after('company_name');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $code) {
            $code->dropColumn(['avatar', 'company_logo']);
        });
    }
};
