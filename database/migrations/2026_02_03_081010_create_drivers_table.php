<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('drivers', function (Blueprint $table) {
            $table->bigIncrements('id'); // ✅ BIGINT PK

            $table->unsignedBigInteger('center_id');

            $table->string('proof_type');
            $table->string('proof_num');

            $table->string('first_name');
            $table->string('last_name');
            $table->string('father_name');
            $table->string('mother_name');

            $table->date('birth_date')->nullable();
            $table->string('birth_place')->nullable();

            $table->string('gender')->nullable();
            $table->string('nationality')->nullable();

            $table->string('phone')->nullable();

            $table->string('address_governorate')->nullable();
            $table->string('address_city')->nullable();
            $table->string('address_district')->nullable();

            $table->date('identity_expiry')->nullable();

            $table->boolean('is_active')->default(true);

            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();

            // Indexes
            $table->index('center_id');
            $table->index(['first_name', 'last_name']);
            $table->index('phone');
            $table->index('is_active');
            $table->index('created_at');

            // رقم الوثيقة مميز ضمن نوع الوثيقة
            $table->unique(['proof_type', 'proof_num']);

            // Foreign Keys
            $table->foreign('center_id')
                ->references('id')
                ->on('centers')
                ->restrictOnDelete();

            $table->foreign('created_by')
                ->references('id')
                ->on('users')
                ->restrictOnDelete();

            $table->foreign('updated_by')
                ->references('id')
                ->on('users')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('drivers');
    }
};
