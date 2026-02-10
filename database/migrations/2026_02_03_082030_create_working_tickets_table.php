<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('working_tickets', function (Blueprint $table) {
            $table->bigIncrements('id'); // ✅ BIGINT PK

            $table->unsignedBigInteger('truck_id');
            $table->unsignedBigInteger('driver_id');

            $table->integer('value');

            $table->date('expired_at')->nullable();

            $table->boolean('is_paid')->default(false);
            $table->timestamp('paid_at')->nullable();


            // ERD: created_at = date, updated_at = timestamp
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->unsignedBigInteger('user_id');

            $table->unsignedInteger('type'); // ERD: integer

            // Indexes
            $table->index('truck_id');
            $table->index('driver_id');
            $table->index('user_id');
            $table->index('is_paid');
            $table->index('paid_at');

            $table->index('expired_at');
            $table->index('type');
            $table->index('created_at');

            // Foreign Keys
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
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('working_tickets');
    }
};
