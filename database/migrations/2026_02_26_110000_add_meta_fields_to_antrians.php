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
        // Add to base table
        Schema::table('antrians', function (Blueprint $table) {
            if (!Schema::hasColumn('antrians', 'meta_template_id')) {
                $table->string('meta_template_id')->nullable()->after('message');
            }
            if (!Schema::hasColumn('antrians', 'payload')) {
                $table->json('payload')->nullable()->after('meta_template_id');
            }
        });

        // Add to all user-specific tables
        $tables = DB::select('SHOW TABLES LIKE "zu%_antrians"');
        foreach ($tables as $table) {
            $tableName = array_values((array)$table)[0];
            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                if (!Schema::hasColumn($tableName, 'meta_template_id')) {
                    $table->string('meta_template_id')->nullable()->after('message');
                }
                if (!Schema::hasColumn($tableName, 'payload')) {
                    $table->json('payload')->nullable()->after('meta_template_id');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('antrians', function (Blueprint $table) {
            $table->dropColumn(['meta_template_id', 'payload']);
        });

        $tables = DB::select('SHOW TABLES LIKE "zu%_antrians"');
        foreach ($tables as $table) {
            $tableName = array_values((array)$table)[0];
            Schema::table($tableName, function (Blueprint $table) {
                $table->dropColumn(['meta_template_id', 'payload']);
            });
        }
    }
};
