<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('centers', function (Blueprint $table) {
            $table->bigIncrements('id'); // ✅ bigint pk

            $table->string('name');
            $table->string('governorate');
            $table->string('admin');
            $table->boolean('is_active')->default(true);

            // ERD: created_at فقط
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('centers');
    }
};
