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
        // 1. Tambahkan kolom pengaturan payroll ke tabel attendance_settings
        Schema::table('attendance_settings', function (Blueprint $table) {
            $table->decimal('daily_rate', 12, 2)->default(150000.00);
            $table->decimal('overtime_rate', 12, 2)->default(25000.00);
            $table->decimal('late_penalty_per_minute', 12, 2)->default(1000.00);
            $table->decimal('absence_penalty_per_day', 12, 2)->default(100000.00);
            $table->boolean('bpjs_kesehatan_active')->default(true);
            $table->boolean('bpjs_ketenagakerjaan_active')->default(true);
        });

        // 2. Tambahkan kolom kasbon ke tabel attendance_employees
        Schema::table('attendance_employees', function (Blueprint $table) {
            $table->decimal('kasbon_balance', 12, 2)->default(0.00);
            $table->decimal('basic_salary_override', 12, 2)->nullable(); // Overriding daily/monthly salary per employee
        });

        // 3. Tabel Proses Bulanan Payroll (Payroll Runs)
        Schema::create('hr_payroll_runs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->date('period_start');
            $table->date('period_end');
            $table->enum('status', ['draft', 'processed', 'paid'])->default('draft');
            $table->decimal('total_disbursed', 15, 2)->default(0.00);
            $table->timestamps();
        });

        // 4. Tabel Detail Slip Gaji Karyawan per Periode (Payroll Details)
        Schema::create('hr_payroll_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payroll_run_id')->constrained('hr_payroll_runs')->onDelete('cascade');
            $table->foreignId('employee_id')->constrained('attendance_employees')->onDelete('cascade');
            $table->integer('days_present')->default(0);
            $table->integer('days_absent')->default(0);
            $table->integer('total_overtime_minutes')->default(0);
            $table->integer('total_late_minutes')->default(0);
            $table->integer('total_leave_days')->default(0);
            
            $table->decimal('amount_basic_salary', 12, 2)->default(0.00);
            $table->decimal('amount_overtime_pay', 12, 2)->default(0.00);
            $table->decimal('amount_late_deduction', 12, 2)->default(0.00);
            $table->decimal('amount_absence_deduction', 12, 2)->default(0.00);
            $table->decimal('amount_bpjs_deduction', 12, 2)->default(0.00);
            $table->decimal('amount_pph21_deduction', 12, 2)->default(0.00);
            $table->decimal('amount_kasbon_deduction', 12, 2)->default(0.00);
            
            $table->decimal('net_salary', 12, 2)->default(0.00);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hr_payroll_details');
        Schema::dropIfExists('hr_payroll_runs');

        Schema::table('attendance_employees', function (Blueprint $table) {
            $table->dropColumn(['kasbon_balance', 'basic_salary_override']);
        });

        Schema::table('attendance_settings', function (Blueprint $table) {
            $table->dropColumn([
                'daily_rate', 
                'overtime_rate', 
                'late_penalty_per_minute', 
                'absence_penalty_per_day', 
                'bpjs_kesehatan_active', 
                'bpjs_ketenagakerjaan_active'
            ]);
        });
    }
};
