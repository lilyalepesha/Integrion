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
        Schema::create('sync_run_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sync_run_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->smallInteger('level');
            $table->string('event', 100);
            $table->text('message')->nullable();
            $table->jsonb('context')->nullable();
            $table->timestampTz('created_at', 6)->useCurrent();

            $table->index(['sync_run_id', 'created_at']);
            $table->index(['level', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sync_run_logs');
    }
};
