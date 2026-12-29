<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $product_id
 * @property int $integration_id
 * @property int|null $last_sync_run_id
 * @property string $external_id
 * @property array<string, mixed>|null $raw_payload
 * @property Carbon|null $source_updated_at
 * @property Carbon|null $last_seen_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
final class ProductSource extends Model
{
    /** @var list<string> */
    protected $fillable = [
        'product_id',
        'integration_id',
        'last_sync_run_id',
        'external_id',
        'raw_payload',
        'source_updated_at',
        'last_seen_at',
    ];

    /**
     * @return array<string, string|class-string>
     */
    protected function casts(): array
    {
        return [
            'raw_payload' => 'array',
            'source_updated_at' => 'datetime',
            'last_seen_at' => 'datetime',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function integration(): BelongsTo
    {
        return $this->belongsTo(Integration::class);
    }

    public function lastSyncRun(): BelongsTo
    {
        return $this->belongsTo(SyncRun::class);
    }
}
