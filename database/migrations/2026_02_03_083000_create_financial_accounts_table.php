<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('financial_accounts', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->string('account_name');
            $table->string('account_type');

            $table->integer('balance')->default(0);

            $table->timestamp('created_at')->useCurrent();

            $table->unsignedBigInteger('center_id');

            // Indexes
            $table->unique('center_id'); // ✅ خزنة واحدة لكل مركز
            $table->index('account_type');
            $table->index('account_name');

            // FK
            $table->foreign('center_id')
                ->references('id')
                ->on('centers')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('financial_accounts');
    }
};
