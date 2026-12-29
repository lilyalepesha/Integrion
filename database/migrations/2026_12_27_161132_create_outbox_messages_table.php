<?php

declare(strict_types=1);

use App\Enums\Outbox\MessageStatusEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('outbox_messages', function (Blueprint $table) {
            $table->id();
            $table->uuid('event_id')->unique();
            $table->string('event_type', 150);
            $table->string('aggregate_type', 100);
            $table->string('aggregate_id', 191);
            $table->jsonb('payload');
            $table->smallInteger('status')->default(MessageStatusEnum::PENDING->value);
            $table->unsignedInteger('attempts')->default(0);
            $table->timestampTz('available_at', 6)->useCurrent();
            $table->timestampTz('locked_at', 6)->nullable();
            $table->timestampTz('published_at', 6)->nullable();
            $table->text('last_error')->nullable();
            $table->timestampTz('created_at', 6)->useCurrent();

            $table->index(['status', 'available_at']);
            $table->index(['aggregate_type', 'aggregate_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('outbox_messages');
    }
};
