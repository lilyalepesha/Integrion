<?php

declare(strict_types=1);

use App\Enums\Webhook\EventStatusEnum;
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
        Schema::create('webhook_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('webhook_endpoint_id')
                ->constrained()
                ->restrictOnDelete();

            $table->string('external_event_id', 191);
            $table->string('event_type', 150);
            $table->jsonb('payload');
            $table->jsonb('headers')->nullable();
            $table->boolean('signature_valid')->nullable();
            $table->smallInteger('status')->default(EventStatusEnum::RECEIVED->value);
            $table->unsignedInteger('attempts')->default(0);
            $table->timestampTz('received_at', 6)->useCurrent();
            $table->timestampTz('processed_at', 6)->nullable();
            $table->text('error_message')->nullable();
            $table->timestampsTz(6);

            $table->unique(
                ['webhook_endpoint_id', 'external_event_id'],
                'webhook_events_endpoint_external_unique'
            );
            $table->index(['status', 'received_at']);
            $table->index(['webhook_endpoint_id', 'received_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('webhook_events');
    }
};
