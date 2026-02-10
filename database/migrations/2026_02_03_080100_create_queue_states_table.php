<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('queue_states', function (Blueprint $table) {
            $table->bigIncrements('id'); // ✅ BIGINT PK

            $table->string('name');

            $table->timestamp('created_at')->useCurrent();

            $table->unique('name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('queue_states');
    }
};
