<?php

declare(strict_types=1);

use App\Enums\Order\StatusEnum;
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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('integration_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->string('external_id', 191)->nullable();
            $table->string('order_number', 100)->nullable();
            $table->smallInteger('status')->default(StatusEnum::PENDING->value);
            $table->char('currency', 3);
            $table->decimal('subtotal', 14, 2)->default(0);
            $table->decimal('tax', 14, 2)->default(0);
            $table->decimal('shipping', 14, 2)->default(0);
            $table->decimal('total', 14, 2)->default(0);
            $table->string('customer_name', 255)->nullable();
            $table->string('customer_email', 255)->nullable();
            $table->jsonb('raw_payload')->nullable();
            $table->timestampTz('ordered_at')->nullable();
            $table->timestampsTz();

            $table->unique(
                ['integration_id', 'external_id'],
                'orders_integration_external_unique'
            );
            $table->index(['user_id', 'created_at']);
            $table->index(['status', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
