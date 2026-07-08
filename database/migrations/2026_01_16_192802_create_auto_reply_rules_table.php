<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('auto_reply_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('platform')->default('facebook'); // facebook, instagram, etc
            $table->enum('trigger_type', ['keyword', 'sentiment', 'all'])->default('all');
            $table->string('trigger_value')->nullable(); // keyword or sentiment value
            $table->text('reply_template'); // response template with {name}, {comment} variables
            $table->boolean('use_ai')->default(false); // use AI to generate contextual reply
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index(['user_id', 'platform', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('auto_reply_rules');
    }
};
