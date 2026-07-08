<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('temporary_places', function (Blueprint $table) {
            $table->string('enrich_status')->default('success')
                ->comment('pending | processing | success | failed');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('temporary_places', function (Blueprint $table) {
            $table->dropColumn('enrich_status');
        });
    }
};
?>
