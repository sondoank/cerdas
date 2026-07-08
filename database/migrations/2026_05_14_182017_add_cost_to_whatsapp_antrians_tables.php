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
        $tables = DB::select('SHOW TABLES LIKE "zu%_antrians"');
        foreach ($tables as $table) {
            $tableName = array_values((array)$table)[0];
            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                if (!Schema::hasColumn($tableName, 'cost')) {
                    $table->integer('cost')->default(0)->after('status');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $tables = DB::select('SHOW TABLES LIKE "zu%_antrians"');
        foreach ($tables as $table) {
            $tableName = array_values((array)$table)[0];
            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                if (Schema::hasColumn($tableName, 'cost')) {
                    $table->dropColumn('cost');
                }
            });
        }
    }
};
