<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\Outbox\MessageStatusEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $event_id
 * @property string $event_type
 * @property string $aggregate_type
 * @property string $aggregate_id
 * @property array<string, mixed> $payload
 * @property MessageStatusEnum $status
 * @property int $attempts
 * @property Carbon $available_at
 * @property Carbon|null $locked_at
 * @property Carbon|null $published_at
 * @property string|null $last_error
 * @property Carbon $created_at
 */
final class OutboxMessage extends Model
{
    public const UPDATED_AT = null;

    /** @var list<string> */
    protected $fillable = [
        'event_id',
        'event_type',
        'aggregate_type',
        'aggregate_id',
        'payload',
        'status',
        'attempts',
        'available_at',
        'locked_at',
        'published_at',
        'last_error',
        'created_at',
    ];

    /**
     * @return array<string, string|class-string>
     */
    protected function casts(): array
    {
        return [
            'payload' => 'array',
            'status' => MessageStatusEnum::class,
            'available_at' => 'datetime',
            'locked_at' => 'datetime',
            'published_at' => 'datetime',
            'created_at' => 'datetime',
        ];
    }
}
