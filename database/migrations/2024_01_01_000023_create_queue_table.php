<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('queue', function (Blueprint $table) {
            $table->id();
            $table->foreignId('center_id')->nullable()->constrained('centers')->nullOnDelete();
            $table->foreignId('truck_id')->nullable()->constrained('trucks')->nullOnDelete();
            $table->foreignId('regticket_id')->nullable()->constrained('registration_tickets')->nullOnDelete();
            $table->integer('queue_index')->nullable();
            $table->foreignId('queue_style_id')->nullable()->constrained('queue_styles')->nullOnDelete();
            $table->foreignId('state')->nullable()->constrained('queue_states')->nullOnDelete();
            $table->timestamp('blocked_until')->nullable();
            $table->foreignId('blocked_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('blocked_reason')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('queue');
    }
};
