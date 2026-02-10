<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ticket_states', function (Blueprint $table) {
            $table->bigIncrements('id'); // ✅ BIGINT PK

            $table->string('name');
            $table->string('description')->nullable();

            // ERD: created_at فقط
            $table->timestamp('created_at')->useCurrent();

            // Indexes
            $table->unique('name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ticket_states');
    }
};
