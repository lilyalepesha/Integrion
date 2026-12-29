<?php

declare(strict_types=1);

use App\Enums\Integration\StatusEnum;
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
        Schema::create('integrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name', 100);
            $table->string('provider', 50);
            $table->text('credentials')->nullable();
            $table->jsonb('settings')->nullable();
            $table->smallInteger('status')->default(StatusEnum::ACTIVE->value);
            $table->timestampsTz();

            $table->index(['provider', 'status']);
            $table->index(['user_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('integrations');
    }
};
