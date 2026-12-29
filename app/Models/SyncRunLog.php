<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\Synchronization\LogLevelEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $sync_run_id
 * @property LogLevelEnum $level
 * @property string $event
 * @property string|null $message
 * @property array<string, mixed>|null $context
 * @property Carbon $created_at
 */
final class SyncRunLog extends Model
{
    public const UPDATED_AT = null;

    /** @var list<string> */
    protected $fillable = [
        'sync_run_id',
        'level',
        'event',
        'message',
        'context',
        'created_at',
    ];

    /**
     * @return array<string, string|class-string>
     */
    protected function casts(): array
    {
        return [
            'level' => LogLevelEnum::class,
            'context' => 'array',
            'created_at' => 'datetime',
        ];
    }

    public function syncRun(): BelongsTo
    {
        return $this->belongsTo(SyncRun::class);
    }
}
