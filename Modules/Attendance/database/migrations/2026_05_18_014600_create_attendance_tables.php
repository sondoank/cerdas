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
        // 1. Settings Absensi per Merchant
        Schema::create('attendance_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Tenant/Merchant Owner
            $table->time('work_start_time')->default('08:00:00');
            $table->time('work_end_time')->default('17:00:00');
            $table->integer('late_tolerance_minutes')->default(15);
            $table->string('latitude')->nullable();
            $table->string('longitude')->nullable();
            $table->integer('radius_meters')->default(100);
            $table->text('wa_template_masuk')->nullable();
            $table->text('wa_template_masuk_telat')->nullable();
            $table->text('wa_template_pulang')->nullable();
            $table->text('wa_template_pulang_telat')->nullable();
            $table->timestamps();
        });

        // 2. Database Anggota (Karyawan/Siswa)
        Schema::create('attendance_employees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Tenant/Merchant Owner
            $table->string('pin')->nullable(); // PIN sidik jari biometrik (ZKTeco PIN/uuid1)
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('phone')->nullable(); // Untuk pengiriman WA ke karyawan
            $table->string('parent_phone')->nullable(); // Untuk pengiriman WA ke orang tua/wali murid
            $table->string('department_or_class')->nullable(); // Divisi / Kelas
            $table->string('position')->nullable(); // Posisi (Guru, Pegawai, Siswa, dll)
            $table->timestamps();

            // Indeks unik PIN dalam ruang lingkup Merchant Owner (Multi-Tenant Unique PIN)
            $table->unique(['user_id', 'pin']);
        });

        // 3. Mesin Biometrik ADMS (ZKTeco/BioFinger)
        Schema::create('attendance_devices', function (Blueprint $table) {
            $table->string('sn')->primary(); // Serial Number mesin fisik
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Tenant/Merchant Owner
            $table->string('name')->nullable();
            $table->string('model')->nullable();
            $table->string('ip_address')->nullable();
            $table->timestamp('last_activity')->nullable();
            $table->unsignedBigInteger('notif_device_id')->nullable(); // Link ke device WA blast jika ada
            $table->timestamps();
        });

        // 4. Antrean Perintah ADMS (ZKTeco Push Protocol Command Queue)
        Schema::create('attendance_commands', function (Blueprint $table) {
            $table->id();
            $table->string('device_sn');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->text('command_content'); // Contoh: DATA FP PIN=123... atau ENROLL_FP...
            $table->timestamp('commit_time')->nullable();
            $table->integer('return_code')->default(0); // 0 = Pending, others = returned
            $table->timestamp('returned_at')->nullable();
            $table->timestamps();

            $table->foreign('device_sn')->references('sn')->on('attendance_devices')->onDelete('cascade');
        });

        // 5. Log Kehadiran (Attendance Records)
        Schema::create('attendance_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Tenant/Merchant Owner
            $table->foreignId('employee_id')->constrained('attendance_employees')->onDelete('cascade');
            $table->date('date'); // YYYY-MM-DD
            $table->time('time_in')->nullable();
            $table->time('time_out')->nullable();
            $table->string('status_in')->nullable(); // 'Masuk', 'Telat', 'Alpha', dll
            $table->string('status_out')->nullable(); // 'Pulang', 'Telat', dll
            $table->integer('late_minutes_in')->default(0);
            $table->string('late_string_in')->nullable();
            $table->integer('late_minutes_out')->default(0);
            $table->string('late_string_out')->nullable();
            $table->string('location_in')->nullable(); // Koordinat GPS atau 'SN:xxx'
            $table->string('location_out')->nullable();
            $table->string('photo_in')->nullable();
            $table->string('photo_out')->nullable();
            $table->timestamps();
        });

        // 6. Template Biometrik Sidik Jari (Fingerprint Templates)
        Schema::create('attendance_fingers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('attendance_employees')->onDelete('cascade');
            $table->integer('finger_id'); // Wajib 0-9
            $table->text('template'); // TMP template sidik jari biometrik
            $table->timestamps();

            $table->unique(['employee_id', 'finger_id']);
        });
    }
 
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendance_fingers');
        Schema::dropIfExists('attendance_logs');
        Schema::dropIfExists('attendance_commands');
        Schema::dropIfExists('attendance_devices');
        Schema::dropIfExists('attendance_employees');
        Schema::dropIfExists('attendance_settings');
    }
};
