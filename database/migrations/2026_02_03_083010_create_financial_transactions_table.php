<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('financial_transactions', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('received_by');

            $table->string('transaction_number');

            $table->enum('ticket_source', ['registration', 'loading', 'pass', 'working']);

            // موجود: رقم التذكرة ضمن الجدول المحدد
            $table->unsignedBigInteger('ticket_id');

            // ✅ جديد: نوع التذكرة من القاموس (tickets_types)
            $table->unsignedBigInteger('ticket_type_id')->nullable();
            
            $table->unsignedBigInteger('financial_account_id');


            $table->integer('amount');

            $table->string('payment_method');

            $table->boolean('receipt_printed')->default(false);
            $table->string('receipt_number')->nullable();

            $table->text('notes')->nullable();

            $table->timestamp('created_at')->useCurrent();

            // Indexes
            $table->unique('transaction_number');
            $table->index('received_by');
            $table->index(['ticket_source', 'ticket_id']); // مهم جدًا
            $table->index('ticket_type_id');
            $table->index('payment_method');
            $table->index('receipt_printed');
            $table->index('created_at');

            // FKs
            $table->foreign('received_by')
                ->references('id')
                ->on('users')
                ->restrictOnDelete();

            $table->foreign('financial_account_id')
                ->references('id')
                ->on('financial_accounts')
                ->restrictOnDelete();

            $table->foreign('ticket_type_id')
                ->references('id')
                ->on('tickets_types')
                ->nullOnDelete();

            // ticket_id ما في FK لأنه يعتمد على ticket_source
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('financial_transactions');
    }
};
