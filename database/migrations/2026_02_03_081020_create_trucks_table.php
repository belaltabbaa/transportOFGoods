<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trucks', function (Blueprint $table) {
            $table->bigIncrements('id'); // ✅ BIGINT PK

            $table->unsignedBigInteger('type_id');

            $table->string('plate_number');
            $table->string('plate_governorate');
            $table->string('vin');

            $table->string('category');
            $table->string('type');

            $table->unsignedBigInteger('color_id');
            $table->string('nation');
            $table->string('owner_name');

            $table->integer('manufacture_year');
            $table->string('model');

            $table->date('license_expiry')->nullable();

            $table->boolean('is_active')->default(true);

            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->unsignedBigInteger('center_id');
            $table->unsignedBigInteger('company_id');
            $table->unsignedBigInteger('maker_id');

            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();

            // Indexes
            $table->index('type_id');
            $table->index('color_id');
            $table->index('center_id');
            $table->index('company_id');
            $table->index('maker_id');
            $table->index('created_by');
            $table->index('updated_by');

            $table->index('plate_number');
            $table->index('plate_governorate');
            $table->unique('vin');

            $table->index('license_expiry');
            $table->index('created_at');

            // Foreign Keys (حسب المتوقع من أسماء الجداول)
            $table->foreign('type_id')
                ->references('id')
                ->on('truck_types')
                ->restrictOnDelete();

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

            $table->foreign('color_id')
                ->references('id')
                ->on('colors')
                ->restrictOnDelete();

            $table->foreign('company_id')
                ->references('id')
                ->on('companies')
                ->restrictOnDelete();

            $table->foreign('maker_id')
                ->references('id')
                ->on('truck_makers')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trucks');
    }
};
