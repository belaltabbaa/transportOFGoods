<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loading_tickets', function (Blueprint $table) {
            $table->bigIncrements('id'); // ✅ BIGINT PK

            $table->unsignedBigInteger('load_id');
            $table->unsignedBigInteger('truck_id');
            $table->unsignedBigInteger('driver_id');
            $table->unsignedBigInteger('user_id');

            $table->integer('value');

            $table->boolean('is_paid')->default(false);
            $table->timestamp('paid_at')->nullable();


            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->unsignedBigInteger('regticket_id');

            $table->unsignedBigInteger('type');
            $table->unsignedBigInteger('state');

            // Indexes
            $table->index('load_id');
            $table->index('truck_id');
            $table->index('driver_id');
            $table->index('user_id');

            $table->index('regticket_id');

            $table->index('is_paid');
            $table->index('paid_at');

            $table->index('type');
            $table->index('state');
            $table->index('created_at');

            // FKs
            $table->foreign('load_id')
                ->references('id')
                ->on('loads')
                ->restrictOnDelete();

            $table->foreign('truck_id')
                ->references('id')
                ->on('trucks')
                ->restrictOnDelete();

            $table->foreign('driver_id')
                ->references('id')
                ->on('drivers')
                ->restrictOnDelete();

            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->restrictOnDelete();

            $table->foreign('regticket_id')
                ->references('id')
                ->on('registration_tickets')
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
        Schema::dropIfExists('loading_tickets');
    }
};
