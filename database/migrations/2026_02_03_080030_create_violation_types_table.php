<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('violation_types', function (Blueprint $table) {
            $table->bigIncrements('id'); // ✅ BIGINT PK

            $table->string('category');
            $table->text('description')->nullable();

            $table->integer('fine_value'); // ERD: integer

            // ERD: created_at فقط
            $table->timestamp('created_at')->useCurrent();

            // Indexes منطقية
            $table->index('category');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('violation_types');
    }
};
