<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audits', function (Blueprint $table) {
            $table->bigIncrements('id'); // bigint pk

            // ✅ أنصح nullable حتى لو انحذف المستخدم تبقى سجلات التدقيق
            $table->unsignedBigInteger('user_id')->nullable();

            $table->string('event');
            $table->string('auditable_type');
            $table->unsignedBigInteger('auditable_id');

            $table->text('old_values')->nullable();
            $table->text('new_values')->nullable();

            $table->string('ip_address')->nullable();
            $table->text('user_agent')->nullable();

            $table->timestamp('created_at')->useCurrent();

            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->nullOnDelete();

            $table->index('user_id');
            $table->index(['auditable_type', 'auditable_id']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audits');
    }
};
