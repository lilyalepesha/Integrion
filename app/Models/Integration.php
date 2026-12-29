<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\Integration\StatusEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $user_id
 * @property string $name
 * @property string $provider
 * @property array<string, string>|null $credentials
 * @property array<string, mixed>|null $settings
 * @property StatusEnum $status
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
final class Integration extends Model
{
    /** @var list<string> */
    protected $fillable = [
        'user_id',
        'name',
        'provider',
        'credentials',
        'settings',
        'status',
    ];

    /**
     * @return array<string, string|class-string>
     */
    protected function casts(): array
    {
        return [
            'credentials' => 'encrypted:array',
            'settings' => 'array',
            'status' => StatusEnum::class,
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function syncRuns(): HasMany
    {
        return $this->hasMany(SyncRun::class);
    }

    public function productSources(): HasMany
    {
        return $this->hasMany(ProductSource::class);
    }

    public function webhookEndpoints(): HasMany
    {
        return $this->hasMany(WebhookEndpoint::class);
    }
}
