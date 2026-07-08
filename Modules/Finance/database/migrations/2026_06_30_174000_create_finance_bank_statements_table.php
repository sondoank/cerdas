<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('finance_bank_statements', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->date('transaction_date');
            $table->string('description');
            $table->decimal('amount', 15, 2);
            $table->enum('type', ['debit', 'credit']); // debit = uang keluar bank, credit = uang masuk bank (dari sisi bank)
            $table->string('status')->default('unmatched'); // unmatched, matched
            $table->unsignedBigInteger('matched_journal_id')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('matched_journal_id')->references('id')->on('finance_journals')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::dropIfExists('finance_bank_statements');
    }
};
