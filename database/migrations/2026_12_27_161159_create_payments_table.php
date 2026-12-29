<?php

declare(strict_types=1);

use App\Enums\Payment\StatusEnum;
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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('integration_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->string('provider', 50);
            $table->string('external_payment_id', 191);
            $table->decimal('amount', 14, 2);
            $table->char('currency', 3);
            $table->smallInteger('status')->default(StatusEnum::PENDING->value);
            $table->string('failure_code', 100)->nullable();
            $table->text('failure_message')->nullable();
            $table->timestampTz('paid_at')->nullable();
            $table->jsonb('raw_payload')->nullable();
            $table->timestampsTz();

            $table->unique(
                ['provider', 'external_payment_id'],
                'payments_provider_external_unique'
            );
            $table->index(['order_id', 'created_at']);
            $table->index(['status', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
