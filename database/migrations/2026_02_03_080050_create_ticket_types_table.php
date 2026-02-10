<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tickets_types', function (Blueprint $table) {
            $table->bigIncrements('id'); // ✅ BIGINT PK

            $table->string('name');
            $table->char('char', 1);
            $table->integer('code');
            $table->integer('value');

            $table->boolean('is_active')->default(true);

            // ERD: created_at فقط
            $table->timestamp('created_at')->useCurrent();

            // Indexes
            $table->unique('code');
            $table->unique('char');
            $table->index('name');
            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets_types');
    }
};
