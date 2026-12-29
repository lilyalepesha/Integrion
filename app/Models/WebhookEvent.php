<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\Webhook\EventStatusEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $webhook_endpoint_id
 * @property string $external_event_id
 * @property string $event_type
 * @property array<string, mixed> $payload
 * @property array<string, mixed>|null $headers
 * @property bool|null $signature_valid
 * @property EventStatusEnum $status
 * @property int $attempts
 * @property Carbon $received_at
 * @property Carbon|null $processed_at
 * @property string|null $error_message
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
final class WebhookEvent extends Model
{
    /** @var list<string> */
    protected $fillable = [
        'webhook_endpoint_id',
        'external_event_id',
        'event_type',
        'payload',
        'headers',
        'signature_valid',
        'status',
        'attempts',
        'received_at',
        'processed_at',
        'error_message',
    ];

    /**
     * @return array<string, string|class-string>
     */
    protected function casts(): array
    {
        return [
            'payload' => 'array',
            'headers' => 'array',
            'signature_valid' => 'boolean',
            'status' => EventStatusEnum::class,
            'received_at' => 'datetime',
            'processed_at' => 'datetime',
        ];
    }

    public function webhookEndpoint(): BelongsTo
    {
        return $this->belongsTo(WebhookEndpoint::class);
    }
}
