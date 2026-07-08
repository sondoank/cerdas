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
        Schema::create('integrations', function (Blueprint $row) {
            $row->id();
            $row->unsignedBigInteger('user_id');
            $row->string('type'); // e.g., 'google_sheets'
            $row->string('name'); // user defined name
            $row->json('config')->nullable(); // configuration for the integration
            $row->boolean('is_active')->default(true);
            $row->timestamps();

            $row->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('integrations');
    }
};
