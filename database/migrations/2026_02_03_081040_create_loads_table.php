<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loads', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('goods_id');
            $table->string('pattern');
            $table->string('load_place');
            $table->string('unload_place');

            $table->unsignedBigInteger('sender');
            $table->unsignedBigInteger('receiver');

            $table->integer('required_truck_count');

            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->unsignedBigInteger('state_id');
            $table->unsignedBigInteger('required_truck_type');
            $table->unsignedBigInteger('center_id');
            $table->unsignedBigInteger('created_by');

            // Indexes
            $table->index('goods_id');
            $table->index('sender');
            $table->index('receiver');
            $table->index('state_id');
            $table->index('required_truck_type');
            $table->index('center_id');
            $table->index('created_by');
            $table->index('created_at');

            // FKs (حسب ERD / المنطق)
            $table->foreign('goods_id')
                ->references('id')
                ->on('goods_types')
                ->restrictOnDelete();

            $table->foreign('sender')
                ->references('id')
                ->on('dests')
                ->restrictOnDelete();

            $table->foreign('receiver')
                ->references('id')
                ->on('dests')
                ->restrictOnDelete();

            $table->foreign('state_id')
                ->references('id')
                ->on('load_states')
                ->restrictOnDelete();

            $table->foreign('required_truck_type')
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
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loads');
    }
};
