<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\Idempotency\StatusEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $user_id
 * @property string $scope
 * @property string $idempotency_key
 * @property string $request_hash
 * @property StatusEnum $status
 * @property int|null $response_status
 * @property array<string, mixed>|null $response_body
 * @property Carbon $expires_at
 * @property Carbon|null $completed_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
final class IdempotencyKey extends Model
{
    /** @var list<string> */
    protected $fillable = [
        'user_id',
        'scope',
        'idempotency_key',
        'request_hash',
        'status',
        'response_status',
        'response_body',
        'expires_at',
        'completed_at',
    ];

    /**
     * @return array<string, string|class-string>
     */
    protected function casts(): array
    {
        return [
            'status' => StatusEnum::class,
            'response_body' => 'array',
            'expires_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
