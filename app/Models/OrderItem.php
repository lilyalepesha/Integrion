<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $order_id
 * @property int|null $product_id
 * @property string|null $external_product_id
 * @property string $title
 * @property string|null $sku
 * @property int $quantity
 * @property string $unit_price
 * @property string $total_price
 * @property array<string, mixed>|null $raw_payload
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
final class OrderItem extends Model
{
    /** @var list<string> */
    protected $fillable = [
        'order_id',
        'product_id',
        'external_product_id',
        'title',
        'sku',
        'quantity',
        'unit_price',
        'total_price',
        'raw_payload',
    ];

    /**
     * @return array<string, string|class-string>
     */
    protected function casts(): array
    {
        return [
            'unit_price' => 'decimal:2',
            'total_price' => 'decimal:2',
            'raw_payload' => 'array',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
