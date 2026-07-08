<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hr_salary_groups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('name');
            $table->enum('salary_type', ['daily', 'weekly', 'monthly'])->default('daily');
            $table->decimal('base_salary', 15, 2)->default(0);
            $table->decimal('overtime_rate', 12, 2)->default(0);
            $table->decimal('late_penalty', 12, 2)->default(0);
            $table->decimal('absence_penalty', 12, 2)->default(0);
            $table->decimal('leave_daily_pay', 12, 2)->default(0);
            $table->enum('absence_mode', ['flat', 'proportional'])->default('flat');
            $table->integer('working_days_per_month')->default(22);
            $table->integer('working_days_per_week')->default(6);
            $table->timestamps();
        });

        Schema::table('attendance_employees', function (Blueprint $table) {
            $table->unsignedBigInteger('salary_group_id')->nullable()->after('basic_salary_override');
            $table->foreign('salary_group_id')->references('id')->on('hr_salary_groups')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('attendance_employees', function (Blueprint $table) {
            $table->dropForeign(['salary_group_id']);
            $table->dropColumn('salary_group_id');
        });

        Schema::dropIfExists('hr_salary_groups');
    }
};
