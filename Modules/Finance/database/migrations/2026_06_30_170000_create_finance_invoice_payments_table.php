<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('finance_invoice_payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('finance_invoice_id');
            $table->unsignedBigInteger('finance_journal_id')->nullable();
            $table->decimal('amount', 15, 2);
            $table->date('payment_date');
            $table->string('payment_method')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('finance_invoice_id')->references('id')->on('finance_invoices')->onDelete('cascade');
            $table->foreign('finance_journal_id')->references('id')->on('finance_journals')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::dropIfExists('finance_invoice_payments');
    }
};
