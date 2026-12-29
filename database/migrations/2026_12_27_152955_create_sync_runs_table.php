<?php

declare(strict_types=1);

use App\Enums\Synchronization\RunStatusEnum;
use App\Enums\Synchronization\TriggerTypeEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('sync_runs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('integration_id')
                ->constrained()
                ->restrictOnDelete();

            $table->smallInteger('status')->default(RunStatusEnum::PENDING->value);
            $table->smallInteger('trigger_type')->default(TriggerTypeEnum::MANUAL->value);
            $table->jsonb('cursor')->nullable();

            $table->bigInteger('total_fetched')->default(0);
            $table->bigInteger('total_created')->default(0);
            $table->bigInteger('total_updated')->default(0);
            $table->bigInteger('total_skipped')->default(0);

            $table->timestampTz('started_at')->nullable();
            $table->timestampTz('finished_at')->nullable();
            $table->uuid('correlation_id')->nullable();
            $table->string('error_code', 100)->nullable();
            $table->text('error_message')->nullable();
            $table->timestampsTz();

            $table->index(['integration_id', 'created_at']);
            $table->index(['status', 'created_at']);
            $table->index('correlation_id');
        });

        DB::statement(<<<'SQL'
            CREATE UNIQUE INDEX sync_runs_one_active_per_integration
            ON sync_runs (integration_id)
            WHERE status IN (1, 2)
        SQL);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('DROP INDEX IF EXISTS sync_runs_one_active_per_integration');
        Schema::dropIfExists('sync_runs');
    }
};
