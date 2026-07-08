<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('manual_payroll_entries', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->comment('Pemilik akun / tenant');
            $table->unsignedBigInteger('employee_id')->comment('ID karyawan dari attendance_employees');
            $table->unsignedSmallInteger('period_year');
            $table->unsignedTinyInteger('period_month');
            $table->unsignedSmallInteger('days_present')->default(0);
            $table->decimal('overtime_hours', 8, 1)->default(0);
            $table->unsignedSmallInteger('late_minutes')->default(0);
            $table->unsignedSmallInteger('days_absent')->default(0);
            $table->decimal('bonus_pct', 5, 2)->default(0)->comment('KPI Bonus %');
            $table->string('source', 20)->default('manual')->comment('manual or csv_import');
            $table->timestamps();

            $table->unique(['user_id', 'employee_id', 'period_year', 'period_month'], 'manual_payroll_unique');
            $table->index(['user_id', 'period_year', 'period_month']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('manual_payroll_entries');
    }
};
