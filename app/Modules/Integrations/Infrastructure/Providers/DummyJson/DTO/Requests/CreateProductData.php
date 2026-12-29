<?php

declare(strict_types=1);

namespace App\Modules\Integrations\Infrastructure\Providers\DummyJson\DTO\Requests;

use Arr;
use Illuminate\Contracts\Support\Arrayable;

final readonly class CreateProductData implements Arrayable
{
    /**
     * @param string $title Product title.
     * @param float $price Product price.
     * @param string|null $description Product description.
     * @param string|null $category Product category.
     * @param string|null $brand Product brand.
     * @param int|null $stock Available stock quantity.
     */
    public function __construct(
        public string $title,
        public float $price,
        public ?string $description = null,
        public ?string $category = null,
        public ?string $brand = null,
        public ?int $stock = null,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return Arr::whereNotNull([
            'title' => $this->title,
            'price' => $this->price,
            'description' => $this->description,
            'category' => $this->category,
            'brand' => $this->brand,
            'stock' => $this->stock,
        ]);
    }
}
