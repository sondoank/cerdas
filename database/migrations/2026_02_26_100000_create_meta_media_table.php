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
        Schema::create('meta_media', function (Blueprint $row) {
            $row->id();
            $row->unsignedBigInteger('user_id');
            $row->string('meta_media_id');
            $row->string('file_name');
            $row->string('file_type'); // image, video, audio, document
            $row->string('mime_type');
            $row->unsignedBigInteger('size');
            $row->string('path')->nullable(); // Local relative path if saved
            $row->timestamps();

            $row->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $row->index('meta_media_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('meta_media');
    }
};
