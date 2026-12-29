<?php

declare(strict_types=1);

namespace App\Modules\Integrations\Infrastructure\Providers\DummyJson\DTO\Responses;

final readonly class ProductDto
{
    public function __construct(
        public int $id,
        public string $title,
        public string $description,
        public string $category,
        public float $price,
        public int $stock,
        public string $thumbnail,
    ) {}
}
