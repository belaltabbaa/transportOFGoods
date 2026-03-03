<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('center_id')->nullable()->constrained('centers')->nullOnDelete();
            $table->foreignId('goods_id')->nullable()->constrained('goods_types')->nullOnDelete();
            $table->string('pattern')->nullable();
            $table->string('load_place')->nullable();
            $table->string('unload_place')->nullable();
            $table->foreignId('sender_id')->nullable()->constrained('dests')->nullOnDelete();
            $table->foreignId('receiver_id')->nullable()->constrained('dests')->nullOnDelete();
            $table->foreignId('required_truck_type')->nullable()->constrained('truck_types')->nullOnDelete();
            $table->integer('required_truck_count')->nullable();
            $table->foreignId('state_id')->nullable()->constrained('load_states')->nullOnDelete();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loads');
    }
};
