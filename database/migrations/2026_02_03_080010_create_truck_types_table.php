<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('truck_types', function (Blueprint $table) {
            $table->bigIncrements('id'); // ✅ BIGINT PK

            $table->string('name');
            $table->text('description')->nullable();

            // ERD: created_at فقط
            $table->timestamp('created_at')->useCurrent();

            // Indexes
            $table->unique('name');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('truck_types');
    }
};
