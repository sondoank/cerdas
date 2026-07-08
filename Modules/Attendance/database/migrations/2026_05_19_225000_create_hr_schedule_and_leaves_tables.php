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
        // 1. Tabel Pola Kerja Utama (Work Patterns)
        Schema::create('hr_work_patterns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // strict tenant isolation
            $table->string('name'); // Contoh: 'Kantor Normal', 'Shift 3 Regu'
            $table->enum('type', ['fixed', 'rotating', 'flexible'])->default('fixed');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // 2. Tabel Definisi Detail Shift Kerja (Shift Definitions)
        Schema::create('hr_shift_definitions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pattern_id')->constrained('hr_work_patterns')->onDelete('cascade');
            $table->string('shift_code', 20); // Contoh: 'PAGI', 'SIANG', 'MALAM'
            $table->string('name', 100);
            $table->time('start_time'); // Contoh: '08:00:00'
            $table->time('end_time'); // Contoh: '17:00:00'
            $table->integer('late_tolerance_minutes')->default(15);
            $table->integer('early_leave_tolerance_minutes')->default(15);
            $table->boolean('is_cross_midnight')->default(false); // Penanganan shift malam melewati jam 00:00
            $table->timestamps();
        });

        // 3. Tabel Jadwal Harian Riil Karyawan (Roster Calendar)
        Schema::create('hr_employee_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // strict tenant isolation
            $table->foreignId('employee_id')->constrained('attendance_employees')->onDelete('cascade');
            $table->date('date'); // Tanggal spesifik roster
            $table->foreignId('shift_id')->nullable()->constrained('hr_shift_definitions')->onDelete('set null'); // Null jika libur
            $table->boolean('is_day_off')->default(false);
            $table->string('day_off_type', 50)->nullable(); // Contoh: 'weekend', 'national_holiday', 'rotating_off'
            $table->string('notes', 255)->nullable();
            $table->timestamps();

            // Karyawan hanya boleh punya 1 roster per hari
            $table->unique(['employee_id', 'date']);
        });

        // 4. Tabel Pengajuan Cuti & Izin (Leave Requests)
        Schema::create('hr_leave_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // strict tenant isolation
            $table->foreignId('employee_id')->constrained('attendance_employees')->onDelete('cascade');
            $table->string('leave_type', 50); // Contoh: 'Cuti Tahunan', 'Sakit', 'Izin Penting'
            $table->date('start_date');
            $table->date('end_date');
            $table->integer('total_days');
            $table->text('reason');
            $table->string('attachment_path', 255)->nullable(); // File surat dokter/pendukung
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });

        // 5. Tabel Pengajuan & Persetujuan Lembur (Overtime Requests)
        Schema::create('hr_overtime_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // strict tenant isolation
            $table->foreignId('employee_id')->constrained('attendance_employees')->onDelete('cascade');
            $table->date('date');
            $table->time('expected_start');
            $table->time('expected_end');
            $table->integer('actual_minutes')->default(0); // Dihitung otomatis saat absen pulang
            $table->text('reason')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();

            // Lembur unik per karyawan per hari
            $table->unique(['employee_id', 'date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hr_overtime_requests');
        Schema::dropIfExists('hr_leave_requests');
        Schema::dropIfExists('hr_employee_schedules');
        Schema::dropIfExists('hr_shift_definitions');
        Schema::dropIfExists('hr_work_patterns');
    }
};
