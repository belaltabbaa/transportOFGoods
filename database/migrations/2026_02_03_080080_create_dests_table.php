<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dests', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->string('type');
            $table->string('name');
            $table->string('phone')->nullable();
            $table->string('address')->nullable();

            $table->timestamp('created_at')->useCurrent();

            $table->index('type');
            $table->index('name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dests');
    }
};
