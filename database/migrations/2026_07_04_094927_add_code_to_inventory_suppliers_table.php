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
        Schema::table('inventory_suppliers', function (Blueprint $table) {
            $table->string('code')->nullable()->after('user_id');
            // Menambahkan index di up()
            $table->unique(['user_id', 'code'], 'inv_supp_usr_code_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inventory_suppliers', function (Blueprint $table) {
            $table->dropUnique('inv_supp_usr_code_unique');
            $table->dropColumn('code');
        });
    }
};
