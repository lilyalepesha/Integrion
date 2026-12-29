<?php

declare(strict_types=1);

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
        Schema::create('product_sources', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('integration_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('last_sync_run_id')
                ->nullable()
                ->constrained('sync_runs')
                ->nullOnDelete();

            $table->string('external_id', 191);
            $table->jsonb('raw_payload')->nullable();
            $table->timestampTz('source_updated_at')->nullable();
            $table->timestampTz('last_seen_at')->nullable();
            $table->timestampsTz();

            $table->unique(['integration_id', 'external_id']);
            $table->index('product_id');
            $table->index(['integration_id', 'last_seen_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_sources');
    }
};
