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
        Schema::create('visit_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->unsignedBigInteger('employee_id');
            $table->foreign('employee_id')->references('id')->on('attendance_employees')->onDelete('cascade');
            $table->string('name');
            $table->date('date');
            $table->string('status', 30)->default('pending'); // pending, in_progress, completed, cancelled
            $table->decimal('total_distance', 8, 2)->nullable();
            $table->decimal('estimated_cost', 12, 2)->nullable();
            $table->timestamps();
        });

        Schema::table('visits', function (Blueprint $table) {
            $table->unsignedBigInteger('visit_schedule_id')->nullable()->after('user_id');
            $table->foreign('visit_schedule_id')->references('id')->on('visit_schedules')->onDelete('cascade');
            
            $table->unsignedBigInteger('employee_id')->nullable()->after('visit_schedule_id');
            $table->foreign('employee_id')->references('id')->on('attendance_employees')->onDelete('cascade');
            
            $table->integer('order_index')->default(0)->after('employee_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('visits', function (Blueprint $table) {
            $table->dropForeign(['visit_schedule_id']);
            $table->dropColumn('visit_schedule_id');
            $table->dropForeign(['employee_id']);
            $table->dropColumn('employee_id');
            $table->dropColumn('order_index');
        });

        Schema::dropIfExists('visit_schedules');
    }
};
