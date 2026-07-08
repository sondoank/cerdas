<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('finance_journals', function (Blueprint $table) {
            $table->boolean('is_locked')->default(false)->after('approval_status');
        });
    }

    public function down(): void
    {
        Schema::table('finance_journals', function (Blueprint $table) {
            $table->dropColumn('is_locked');
        });
    }
};
