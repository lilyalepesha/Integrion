<?php

declare(strict_types=1);

namespace App\Modules\Integrations\Infrastructure\Providers\DummyJson\DTO\Requests;

use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Arr;

final readonly class UpdateProductData implements Arrayable
{
    public function __construct(
        public ?string $title = null,
        public ?string $description = null,
        public ?float $price = null,
        public ?int $stock = null,
        public ?string $category = null,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return Arr::whereNotNull([
            'title' => $this->title,
            'description' => $this->description,
            'price' => $this->price,
            'stock' => $this->stock,
            'category' => $this->category,
        ]);
    }
}
