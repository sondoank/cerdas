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
        Schema::table('attendance_employees', function (Blueprint $table) {
            $table->enum('nationality', ['WNI', 'WNA'])->default('WNI')->after('employee_id_number');
            $table->char('province_id', 2)->collation('utf8_unicode_ci')->nullable()->after('nationality');
            $table->char('city_id', 4)->collation('utf8_unicode_ci')->nullable()->after('province_id');
            $table->char('district_id', 7)->collation('utf8_unicode_ci')->nullable()->after('city_id');
            $table->char('villge_id', 10)->collation('utf8_unicode_ci')->nullable()->after('district_id');
            
            $table->foreign('province_id')->references('id')->on('provinsis')->onDelete('set null');
            $table->foreign('city_id')->references('id')->on('kabupatens')->onDelete('set null');
            $table->foreign('district_id')->references('id')->on('kecamatans')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendance_employees', function (Blueprint $table) {
            $table->dropForeign(['province_id']);
            $table->dropForeign(['city_id']);
            $table->dropForeign(['district_id']);
            $table->dropColumn(['nationality', 'province_id', 'city_id', 'district_id', 'villge_id']);
        });
    }
};
