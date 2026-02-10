<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('center_id')->nullable();

            $table->string('username');
            $table->string('password');
            $table->string('acc_name');
            $table->boolean('is_active')->default(true);

            // ERD: created_at + updated_at
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->foreign('center_id')
                ->references('id')
                ->on('centers')
                ->restrictOnDelete();

            $table->index('center_id');
            $table->unique('username');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
