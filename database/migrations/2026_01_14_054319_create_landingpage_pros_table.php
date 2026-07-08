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
        Schema::create('landingpage_pros', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('device_id')->nullable(); // Untuk integrasi WA otomatis
            $table->string('url')->unique(); // Slug halaman: aiwhat.in/namapage
            $table->string('title'); // Judul halaman (internal & meta title)
            
            // Core Flexibility
            $table->longText('components')->nullable(); // JSON Array: Struktur blok [Hero, Testi, Form, dll]
            $table->longText('design')->nullable(); // JSON Object: Warna, Font, Background global
            
            // Analytics & Status
            $table->integer('view_count')->default(0);
            $table->boolean('status')->default(true); // 1 = Publish, 0 = Draft
            
            $table->timestamps();

            // Index
            $table->index('user_id');
            $table->index('url');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('landingpage_pros');
    }
};
