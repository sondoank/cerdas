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
        // 1. Table KPI Targets
        if (!Schema::hasTable('hr_kpi_targets')) {
            Schema::create('hr_kpi_targets', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                $table->foreignId('employee_id')->constrained('attendance_employees')->onDelete('cascade');
                $table->year('period_year');
                $table->tinyInteger('period_month');
                $table->text('monthly_target')->nullable();
                $table->timestamps();

                $table->unique(['employee_id', 'period_year', 'period_month']);
            });
        }

        // 2. Table KPI Scores
        if (!Schema::hasTable('hr_kpi_scores')) {
            Schema::create('hr_kpi_scores', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                $table->foreignId('employee_id')->constrained('attendance_employees')->onDelete('cascade');
                $table->year('period_year');
                $table->tinyInteger('period_month');
                $table->integer('score_discipline')->default(100);
                $table->tinyInteger('achievement_pct')->nullable(); // 0-100 diisi manager
                $table->tinyInteger('quality_rating')->nullable();  // 1-5 diisi manager
                $table->text('manager_notes')->nullable();
                $table->decimal('final_score', 5, 2)->nullable();
                $table->decimal('bonus_pct', 5, 2)->nullable();
                $table->timestamps();

                $table->unique(['employee_id', 'period_year', 'period_month']);
            });
        }

        // 3. Table Reimbursements
        if (!Schema::hasTable('hr_reimbursements')) {
            Schema::create('hr_reimbursements', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                $table->foreignId('employee_id')->constrained('attendance_employees')->onDelete('cascade');
                $table->string('category', 50); // transport, kesehatan, operasional
                $table->decimal('amount', 12, 2);
                $table->text('description')->nullable();
                $table->string('receipt_photo', 255)->nullable();
                $table->enum('status', ['pending', 'approved', 'rejected', 'paid'])->default('pending');
                $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null');
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hr_reimbursements');
        Schema::dropIfExists('hr_kpi_scores');
        Schema::dropIfExists('hr_kpi_targets');
    }
};
