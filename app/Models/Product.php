<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $title
 * @property string|null $description
 * @property string|null $category
 * @property string|null $brand
 * @property string|null $price
 * @property string $currency
 * @property string|null $rating
 * @property int|null $stock
 * @property string|null $thumbnail_url
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
final class Product extends Model
{
    /** @var list<string> */
    protected $fillable = [
        'title',
        'description',
        'category',
        'brand',
        'price',
        'currency',
        'rating',
        'stock',
        'thumbnail_url',
    ];

    /**
     * @return array<string, string|class-string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'rating' => 'decimal:2',
        ];
    }

    public function productSources(): HasMany
    {
        return $this->hasMany(ProductSource::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
