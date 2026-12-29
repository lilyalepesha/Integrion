<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\Synchronization\RunStatusEnum;
use App\Enums\Synchronization\TriggerTypeEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $integration_id
 * @property RunStatusEnum $status
 * @property TriggerTypeEnum $trigger_type
 * @property array<string, mixed>|null $cursor
 * @property int $total_fetched
 * @property int $total_created
 * @property int $total_updated
 * @property int $total_skipped
 * @property Carbon|null $started_at
 * @property Carbon|null $finished_at
 * @property string|null $correlation_id
 * @property string|null $error_code
 * @property string|null $error_message
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
final class SyncRun extends Model
{
    /** @var list<string> */
    protected $fillable = [
        'integration_id',
        'status',
        'trigger_type',
        'cursor',
        'total_fetched',
        'total_created',
        'total_updated',
        'total_skipped',
        'started_at',
        'finished_at',
        'correlation_id',
        'error_code',
        'error_message',
    ];

    /**
     * @return array<string, string|class-string>
     */
    protected function casts(): array
    {
        return [
            'status' => RunStatusEnum::class,
            'trigger_type' => TriggerTypeEnum::class,
            'cursor' => 'array',
            'started_at' => 'datetime',
            'finished_at' => 'datetime',
        ];
    }

    public function integration(): BelongsTo
    {
        return $this->belongsTo(Integration::class);
    }

    public function productSources(): HasMany
    {
        return $this->hasMany(ProductSource::class, 'last_sync_run_id');
    }

    public function syncRunLogs(): HasMany
    {
        return $this->hasMany(SyncRunLog::class);
    }
}
