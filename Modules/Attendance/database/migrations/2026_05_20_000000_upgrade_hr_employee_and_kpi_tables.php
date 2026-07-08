<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Sprint A: Upgrade tabel karyawan dengan data pribadi & profesional lengkap
        Schema::table('attendance_employees', function (Blueprint $table) {
            // Informasi Pribadi
            $table->string('nik_ktp', 20)->nullable()->after('position');
            $table->string('npwp', 25)->nullable()->after('nik_ktp');
            $table->date('birth_date')->nullable()->after('npwp');
            $table->enum('gender', ['L', 'P'])->nullable()->after('birth_date');
            $table->text('address')->nullable()->after('gender');
            $table->string('emergency_contact', 100)->nullable()->after('address');
            $table->string('emergency_phone', 25)->nullable()->after('emergency_contact');

            // Data Profesional
            $table->enum('employment_status', ['kontrak', 'tetap', 'magang', 'freelance'])->default('tetap')->after('emergency_phone');
            $table->date('joined_date')->nullable()->after('employment_status');
            $table->date('contract_end_date')->nullable()->after('joined_date');
            $table->string('employee_id_number', 30)->nullable()->after('contract_end_date'); // NIK Internal

            // Dokumen Digital (path ke file)
            $table->string('photo_profile', 255)->nullable()->after('employee_id_number');
            $table->string('photo_ktp', 255)->nullable()->after('photo_profile');
            $table->string('photo_ijazah', 255)->nullable()->after('photo_ktp');
        });

        // Sprint B: Tabel KPI & Kinerja
        Schema::create('hr_kpi_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('employee_id')->constrained('attendance_employees')->onDelete('cascade');
            $table->smallInteger('period_year');
            $table->tinyInteger('period_month'); // 1-12
            $table->string('monthly_target', 500)->nullable(); // Deskripsi target

            // Komponen 1: Skor Kedisiplinan (Dihitung otomatis)
            $table->integer('score_discipline')->default(100);
            $table->integer('late_count')->default(0);
            $table->integer('absent_count')->default(0);
            $table->integer('overtime_count')->default(0);

            // Komponen 2: Skor Kinerja (Diisi manager)
            $table->tinyInteger('achievement_pct')->default(0);   // 0-100%
            $table->tinyInteger('quality_rating')->default(0);    // 1-5 bintang
            $table->text('manager_notes')->nullable();

            // Hasil Akhir
            $table->decimal('final_score', 5, 2)->default(0.00);  // Skor gabungan
            $table->decimal('bonus_pct', 5, 2)->default(0.00);    // % bonus yang diberikan

            $table->timestamps();
            $table->unique(['employee_id', 'period_year', 'period_month']); // Satu KPI per karyawan per bulan
        });

        // Sprint D: Tabel Reimbursement ESS
        Schema::create('hr_reimbursements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('employee_id')->constrained('attendance_employees')->onDelete('cascade');
            $table->string('category', 50)->default('operasional'); // transport, kesehatan, operasional
            $table->decimal('amount', 12, 2);
            $table->text('description');
            $table->string('receipt_photo', 255)->nullable(); // Foto struk/nota
            $table->enum('status', ['pending', 'approved', 'rejected', 'paid'])->default('pending');
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hr_reimbursements');
        Schema::dropIfExists('hr_kpi_scores');
        Schema::table('attendance_employees', function (Blueprint $table) {
            $table->dropColumn([
                'nik_ktp', 'npwp', 'birth_date', 'gender', 'address',
                'emergency_contact', 'emergency_phone', 'employment_status',
                'joined_date', 'contract_end_date', 'employee_id_number',
                'photo_profile', 'photo_ktp', 'photo_ijazah',
            ]);
        });
    }
};
