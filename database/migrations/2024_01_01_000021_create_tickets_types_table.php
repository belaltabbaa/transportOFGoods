<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tickets_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('char')->nullable();
            $table->integer('code')->nullable();
            $table->bigInteger('value')->nullable();
            $table->text('description')->nullable();
            $table->float('min_weight')->nullable();
            $table->float('max_weight')->nullable();
            $table->boolean('is_private')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets_types');
    }
};