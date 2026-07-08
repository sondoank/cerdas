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
        Schema::table('hr_payroll_runs', function (Blueprint $table) {
            if (!Schema::hasColumn('hr_payroll_runs', 'year')) {
                $table->integer('year')->after('user_id');
            }
            if (!Schema::hasColumn('hr_payroll_runs', 'month')) {
                $table->integer('month')->after('year');
            }
            if (!Schema::hasColumn('hr_payroll_runs', 'run_date')) {
                $table->date('run_date')->nullable()->after('period_end');
            }
            if (!Schema::hasColumn('hr_payroll_runs', 'notes')) {
                $table->text('notes')->nullable()->after('status');
            }
        });

        Schema::table('hr_payroll_details', function (Blueprint $table) {
            if (!Schema::hasColumn('hr_payroll_details', 'amount_thr')) {
                $table->decimal('amount_thr', 15, 2)->default(0)->after('amount_kasbon_deduction');
            }
            if (!Schema::hasColumn('hr_payroll_details', 'amount_reimbursement')) {
                $table->decimal('amount_reimbursement', 15, 2)->default(0)->after('amount_thr');
            }
            if (!Schema::hasColumn('hr_payroll_details', 'amount_allowances')) {
                $table->decimal('amount_allowances', 15, 2)->default(0)->after('amount_basic_salary');
            }
            if (!Schema::hasColumn('hr_payroll_details', 'amount_bonus')) {
                $table->decimal('amount_bonus', 15, 2)->default(0)->after('amount_allowances');
            }
            if (!Schema::hasColumn('hr_payroll_details', 'custom_components_json')) {
                $table->json('custom_components_json')->nullable()->after('amount_reimbursement');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('hr_payroll_details', function (Blueprint $table) {
            $table->dropColumn(['pph21_deduction', 'thr_amount', 'reimbursement_amount']);
        });
    }
};
