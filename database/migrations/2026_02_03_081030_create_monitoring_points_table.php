<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('monitoring_points', function (Blueprint $table) {
            $table->bigIncrements('id'); // ✅ BIGINT PK

            $table->string('name');
            $table->string('governorate');
            $table->string('location');

            $table->boolean('is_active')->default(true);

            $table->timestamp('created_at')->useCurrent();

            // Indexes
            $table->index('name');
            $table->index('governorate');
            $table->index('is_active');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('monitoring_points');
    }
};
