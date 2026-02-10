<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('truck_makers', function (Blueprint $table) {
            $table->bigIncrements('id'); // ✅ BIGINT PK

            $table->string('name');

            // ERD: created_at فقط
            $table->timestamp('created_at')->useCurrent();

            // Indexes
            $table->unique('name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('truck_makers');
    }
};
