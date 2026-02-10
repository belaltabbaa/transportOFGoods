<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('goods_types', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->string('code');
            $table->string('name');

            $table->timestamp('created_at')->useCurrent();

            $table->unique('code');
            $table->index('name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('goods_types');
    }
};
