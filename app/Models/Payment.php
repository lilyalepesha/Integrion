<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\Payment\StatusEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $order_id
 * @property int|null $integration_id
 * @property string $provider
 * @property string $external_payment_id
 * @property string $amount
 * @property string $currency
 * @property StatusEnum $status
 * @property string|null $failure_code
 * @property string|null $failure_message
 * @property Carbon|null $paid_at
 * @property array<string, mixed>|null $raw_payload
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
final class Payment extends Model
{
    /** @var list<string> */
    protected $fillable = [
        'order_id',
        'integration_id',
        'provider',
        'external_payment_id',
        'amount',
        'currency',
        'status',
        'failure_code',
        'failure_message',
        'paid_at',
        'raw_payload',
    ];

    /**
     * @return array<string, string|class-string>
     */
    protected function casts(): array
    {
        return [
            'status' => StatusEnum::class,
            'amount' => 'decimal:2',
            'paid_at' => 'datetime',
            'raw_payload' => 'array',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function integration(): BelongsTo
    {
        return $this->belongsTo(Integration::class);
    }
}
