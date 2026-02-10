<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('violations', function (Blueprint $table) {
            $table->bigIncrements('id'); // ✅ BIGINT PK

            $table->unsignedBigInteger('truck_id');
            $table->unsignedBigInteger('center_id');
            $table->unsignedBigInteger('driver_id');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('violation_type_id');

            $table->date('ban_start_date')->nullable();
            $table->date('ban_end_date')->nullable();

            $table->unsignedBigInteger('state');

            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();

            // Indexes
            $table->index('center_id');
            $table->index('truck_id');
            $table->index('driver_id');
            $table->index('created_by');
            $table->index('violation_type_id');
            $table->index('created_at');

            // Foreign Keys (كلها BIGINT لازم تكون بالجداول المرجعية)
            $table->foreign('center_id')
                ->references('id')
                ->on('centers')
                ->restrictOnDelete();

            $table->foreign('truck_id')
                ->references('id')
                ->on('trucks')
                ->restrictOnDelete();

            $table->foreign('driver_id')
                ->references('id')
                ->on('drivers')
                ->restrictOnDelete();

            $table->foreign('state')
                ->references('id')
                ->on('violation_states')
                ->restrictOnDelete();


            $table->foreign('created_by')
                ->references('id')
                ->on('users')
                ->restrictOnDelete();

            $table->foreign('violation_type_id')
                ->references('id')
                ->on('violation_types')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('violations');
    }
};
