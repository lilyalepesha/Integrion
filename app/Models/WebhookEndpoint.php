<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int|null $integration_id
 * @property string $name
 * @property string $endpoint_key
 * @property string $secret
 * @property bool $is_active
 * @property list<string>|null $allowed_ips
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
final class WebhookEndpoint extends Model
{
    /** @var list<string> */
    protected $fillable = [
        'integration_id',
        'name',
        'endpoint_key',
        'secret',
        'is_active',
        'allowed_ips',
    ];

    /**
     * @return array<string, string|class-string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'allowed_ips' => 'array',
            'secret' => 'encrypted',
        ];
    }

    public function integration(): BelongsTo
    {
        return $this->belongsTo(Integration::class);
    }

    public function webhookEvents(): HasMany
    {
        return $this->hasMany(WebhookEvent::class);
    }
}
