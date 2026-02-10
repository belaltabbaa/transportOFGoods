<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('companies', function (Blueprint $table) {
            $table->bigIncrements('id'); // ✅ BIGINT PK

            $table->unsignedBigInteger('center_id'); // ERD: integer FK (صار BIGINT)

            $table->string('name');
            $table->string('manager_name');
            $table->string('phone');
            $table->text('manager'); // ERD: text

            $table->boolean('is_government')->default(false);
            $table->string('country');

            $table->date('created_date')->nullable(); // ERD: date

            $table->boolean('is_active')->default(true);

            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();

            // Indexes
            $table->index('center_id');
            $table->index('name');
            $table->index('phone');
            $table->index('is_government');
            $table->index('is_active');
            $table->index('created_at');

            // FK
            $table->foreign('center_id')
                ->references('id')
                ->on('centers')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
