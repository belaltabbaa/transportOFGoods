<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pass_tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('loadticket_id')->nullable()->constrained('loading_tickets')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('type')->nullable()->constrained('tickets_types')->nullOnDelete();
            $table->bigInteger('value')->nullable();
            $table->boolean('third_country_approval')->default(false);
            $table->foreignId('state')->nullable()->constrained('ticket_states')->nullOnDelete();
            $table->boolean('is_paid')->default(false);
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pass_tickets');
    }
};
