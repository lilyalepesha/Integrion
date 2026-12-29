<?php

declare(strict_types=1);

namespace App\Modules\Integrations\Infrastructure\Providers\DummyJson\DTO\Responses;

final readonly class ProductListResponse
{
    /**
     * @param  list<ProductDto>  $products
     */
    public function __construct(
        public array $products,
        public int $total,
        public int $skip,
        public int $limit,
    ) {}
}
