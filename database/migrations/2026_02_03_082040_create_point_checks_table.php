<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('point_checks', function (Blueprint $table) {
            $table->bigIncrements('id'); // ✅ BIGINT PK

            $table->unsignedBigInteger('point_id');
            $table->unsignedBigInteger('truck_id');

            $table->timestamp('check_time');

            $table->timestamp('created_at')->useCurrent();

            $table->unsignedBigInteger('driver_id');
            $table->unsignedBigInteger('checked_by');

            // Indexes
            $table->index('point_id');
            $table->index('truck_id');
            $table->index('driver_id');
            $table->index('checked_by');
            $table->index('check_time');
            $table->index('created_at');

            // Foreign Keys
            $table->foreign('point_id')
                ->references('id')
                ->on('monitoring_points')
                ->restrictOnDelete();

            $table->foreign('truck_id')
                ->references('id')
                ->on('trucks')
                ->restrictOnDelete();

            $table->foreign('driver_id')
                ->references('id')
                ->on('drivers')
                ->restrictOnDelete();

            $table->foreign('checked_by')
                ->references('id')
                ->on('users')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('point_checks');
    }
};
