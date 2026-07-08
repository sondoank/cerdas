<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pos_registers', function (Blueprint $table) {
            $table->string('token')->unique()->nullable()->after('name');
            $table->string('pin', 6)->nullable()->after('token'); // Optional PIN per register
            $table->string('description')->nullable()->after('pin');
        });

        // Generate tokens for existing registers
        DB::table('pos_registers')->orderBy('id')->each(function ($register) {
            DB::table('pos_registers')
                ->where('id', $register->id)
                ->update(['token' => Str::random(32)]);
        });
    }

    public function down(): void
    {
        Schema::table('pos_registers', function (Blueprint $table) {
            $table->dropColumn(['token', 'pin', 'description']);
        });
    }
};
