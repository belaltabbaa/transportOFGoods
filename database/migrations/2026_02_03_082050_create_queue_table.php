<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('queue', function (Blueprint $table) {
            $table->bigIncrements('id'); // ✅ BIGINT PK

            $table->unsignedBigInteger('truck_id');
            $table->unsignedBigInteger('center_id');
            $table->unsignedBigInteger('regticket_id');

            $table->integer('queue_index');

            $table->date('blocked_until')->nullable();
            $table->unsignedBigInteger('blocked_by')->nullable();
            $table->text('blocked_reason')->nullable();

            $table->unsignedBigInteger('queue_style_id');

            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();

            // ERD: state integer → رح نخليه BIGINT FK
            $table->unsignedBigInteger('state');

            // Indexes
            $table->index('truck_id');
            $table->index('center_id');
            $table->index('regticket_id');
            $table->index('queue_style_id');
            $table->index('state');
            $table->index('queue_index');
            $table->index('created_at');

            // (اختياري وعملي) منع تكرار نفس الشاحنة في نفس المركز
            $table->unique(['center_id', 'truck_id']);

            // FKs
            $table->foreign('truck_id')
                ->references('id')
                ->on('trucks')
                ->restrictOnDelete();

            $table->foreign('center_id')
                ->references('id')
                ->on('centers')
                ->restrictOnDelete();

            $table->foreign('regticket_id')
                ->references('id')
                ->on('registration_tickets')
                ->restrictOnDelete();

            $table->foreign('queue_style_id')
                ->references('id')
                ->on('queue_styles')
                ->restrictOnDelete();

            $table->foreign('state')
                ->references('id')
                ->on('queue_states')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('queue');
    }
};
