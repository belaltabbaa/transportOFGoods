<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('financial_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_number')->unique();
            $table->unsignedBigInteger('ticket_id')->nullable();
            $table->string('ticket_source');
            $table->bigInteger('amount')->nullable();
            $table->string('payment_method')->nullable();
            $table->unsignedBigInteger('received_by')->nullable();
            $table->boolean('receipt_printed')->default(false);
            $table->string('receipt_number')->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('financial_transactions');
    }
};
