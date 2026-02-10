<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pass_tickets', function (Blueprint $table) {
            $table->bigIncrements('id'); // ✅ BIGINT PK

            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('loadticket_id');

            $table->integer('value');

            $table->boolean('third_country_approval')->default(false);

            $table->boolean('is_paid')->default(false);
            $table->timestamp('paid_at')->nullable();

            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->unsignedBigInteger('type');
            $table->unsignedBigInteger('state');

            // Indexes
            $table->index('user_id');
            $table->index('loadticket_id');
            $table->index('is_paid');
            $table->index('paid_at');

            $table->index('third_country_approval');
            $table->index('type');
            $table->index('state');
            $table->index('created_at');

            // FKs
            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->restrictOnDelete();

            $table->foreign('loadticket_id')
                ->references('id')
                ->on('loading_tickets')
                ->restrictOnDelete();

            $table->foreign('type')
                ->references('id')
                ->on('tickets_types')
                ->restrictOnDelete();

            $table->foreign('state')
                ->references('id')
                ->on('ticket_states')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pass_tickets');
    }
};
