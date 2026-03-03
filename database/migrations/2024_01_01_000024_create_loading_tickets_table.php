<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loading_tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('truck_id')->nullable()->constrained('trucks')->nullOnDelete();
            $table->foreignId('driver_id')->nullable()->constrained('drivers')->nullOnDelete();
            $table->foreignId('load_id')->nullable()->constrained('loads')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('regticket_id')->nullable()->constrained('registration_tickets')->nullOnDelete();
            $table->foreignId('type')->nullable()->constrained('tickets_types')->nullOnDelete();
            $table->bigInteger('value')->nullable();
            $table->foreignId('state')->nullable()->constrained('ticket_states')->nullOnDelete();
            $table->boolean('is_paid')->default(false);
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loading_tickets');
    }
};
