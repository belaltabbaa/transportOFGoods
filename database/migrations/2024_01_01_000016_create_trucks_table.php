<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trucks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('center_id')->nullable()->constrained('centers')->nullOnDelete();
            $table->string('plate_number')->unique();
            $table->string('plate_governorate');
            $table->string('vin')->unique()->nullable();
            $table->string('category')->nullable();
            $table->foreignId('type_id')->nullable()->constrained('truck_types')->nullOnDelete();
            $table->string('type')->nullable();
            $table->foreignId('color_id')->nullable()->constrained('colors')->nullOnDelete();
            $table->string('nation')->nullable();
            $table->string('owner_name')->nullable();
            $table->foreignId('company_id')->nullable()->constrained('companies')->nullOnDelete();
            $table->foreignId('maker_id')->nullable()->constrained('truck_makers')->nullOnDelete();
            $table->integer('manufacture_year')->nullable();
            $table->string('model')->nullable();
            $table->date('license_expiry')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();

            $table->index('plate_number');
            $table->index('vin');
            $table->index(['company_id', 'is_active']);
            $table->index('license_expiry');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trucks');
    }
};
