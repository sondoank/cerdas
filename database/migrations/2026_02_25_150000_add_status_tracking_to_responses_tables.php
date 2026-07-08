<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Update the base template table
        if (Schema::hasTable('responses')) {
            Schema::table('responses', function (Blueprint $table) {
                if (!Schema::hasColumn('responses', 'message_id')) {
                    $table->string('message_id')->nullable()->after('json')->index();
                }
                if (!Schema::hasColumn('responses', 'status')) {
                    $table->string('status')->nullable()->after('message_id');
                }
            });
        }

        // 2. Update all existing user-specific tables
        $tables = DB::select("SHOW TABLES LIKE 'zu%_responses'");
        
        foreach ($tables as $table) {
            $tableName = array_values((array)$table)[0];
            
            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                if (!Schema::hasColumn($tableName, 'message_id')) {
                    $table->string('message_id')->nullable()->after('json')->index();
                }
                if (!Schema::hasColumn($tableName, 'status')) {
                    $table->string('status')->nullable()->after('message_id');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('responses', function (Blueprint $table) {
            $table->dropColumn(['message_id', 'status']);
        });

        $tables = DB::select("SHOW TABLES LIKE 'zu%_responses'");
        foreach ($tables as $table) {
            $tableName = array_values((array)$table)[0];
            Schema::table($tableName, function (Blueprint $table) {
                $table->dropColumn(['message_id', 'status']);
            });
        }
    }
};
