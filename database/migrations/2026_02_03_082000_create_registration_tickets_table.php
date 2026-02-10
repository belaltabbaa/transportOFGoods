<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registration_tickets', function (Blueprint $table) {
            $table->bigIncrements('id'); // ✅ BIGINT PK

            $table->unsignedBigInteger('truck_id');
            $table->unsignedBigInteger('driver_id');
            $table->unsignedBigInteger('user_id');

            $table->integer('value');

            $table->boolean('stay_overnight')->default(false);
            $table->boolean('is_fixed')->default(false);

            $table->integer('fixed_days_count')->default(0);

            $table->boolean('is_paid')->default(false);
            $table->timestamp('paid_at')->nullable();

            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();

            // ERD: type/state integer (رح نرفعهم لـ BIGINT FK لأننا وحدنا المفاتيح)
            $table->unsignedBigInteger('type');
            $table->unsignedBigInteger('state');

            // Indexes
            $table->index('truck_id');
            $table->index('driver_id');
            $table->index('user_id');

            $table->index('is_paid');
            $table->index('paid_at');

            $table->index('type');
            $table->index('state');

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

            // ✅ ربط النوع والحالة بقواميسهم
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
        Schema::dropIfExists('registration_tickets');
    }
};
