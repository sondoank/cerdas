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
            if (!Schema::hasColumn('users', 'sapaan')) {
                $table->string('sapaan')->nullable()->after('email');
            }
            if (!Schema::hasColumn('users', 'panggilan')) {
                $table->string('panggilan')->nullable()->after('sapaan');
            }
            if (!Schema::hasColumn('users', 'phone')) {
                $table->string('phone')->nullable()->after('panggilan');
            }
            if (!Schema::hasColumn('users', 'jenis_kelamin')) {
                $table->string('jenis_kelamin')->nullable()->after('phone'); // L/P
            }
            if (!Schema::hasColumn('users', 'alamat')) {
                $table->text('alamat')->nullable()->after('jenis_kelamin');
            }
            if (!Schema::hasColumn('users', 'bank_name')) {
                $table->string('bank_name')->nullable()->after('alamat');
            }
            if (!Schema::hasColumn('users', 'bank_account_no')) {
                $table->string('bank_account_no')->nullable()->after('bank_name');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['sapaan', 'panggilan', 'phone', 'jenis_kelamin', 'alamat', 'bank_name', 'bank_account_no']);
        });
    }
};
