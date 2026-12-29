<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\Order\StatusEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $user_id
 * @property int|null $integration_id
 * @property string|null $external_id
 * @property string|null $order_number
 * @property StatusEnum $status
 * @property string $currency
 * @property string $subtotal
 * @property string $tax
 * @property string $shipping
 * @property string $total
 * @property string|null $customer_name
 * @property string|null $customer_email
 * @property array<string, mixed>|null $raw_payload
 * @property Carbon|null $ordered_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
final class Order extends Model
{
    /** @var list<string> */
    protected $fillable = [
        'user_id',
        'integration_id',
        'external_id',
        'order_number',
        'status',
        'currency',
        'subtotal',
        'tax',
        'shipping',
        'total',
        'customer_name',
        'customer_email',
        'raw_payload',
        'ordered_at',
    ];

    /**
     * @return array<string, string|class-string>
     */
    protected function casts(): array
    {
        return [
            'status' => StatusEnum::class,
            'subtotal' => 'decimal:2',
            'tax' => 'decimal:2',
            'shipping' => 'decimal:2',
            'total' => 'decimal:2',
            'raw_payload' => 'array',
            'ordered_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function integration(): BelongsTo
    {
        return $this->belongsTo(Integration::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}
