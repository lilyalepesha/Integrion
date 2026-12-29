<?php

declare(strict_types=1);

namespace App\Modules\Integrations\Infrastructure\Providers\DummyJson\Mappers;

use App\Modules\Integrations\Infrastructure\Providers\DummyJson\DTO\Responses\ProductDto;
use App\Modules\Integrations\Infrastructure\Providers\DummyJson\DTO\Responses\ProductListResponse;
use UnexpectedValueException;

final class DummyJsonProductMapper
{
    public function mapProduct(mixed $data): ProductDto
    {
        if (! is_array($data)
            || ! isset($data['id'], $data['title'], $data['description'], $data['category'], $data['price'], $data['stock'], $data['thumbnail'])
            || ! is_int($data['id'])
            || ! is_string($data['title'])
            || ! is_string($data['description'])
            || ! is_string($data['category'])
            || (! is_int($data['price']) && ! is_float($data['price']))
            || ! is_int($data['stock'])
            || ! is_string($data['thumbnail'])
        ) {
            throw new UnexpectedValueException('DummyJSON product response has an unexpected structure.');
        }

        return new ProductDto(
            id: $data['id'],
            title: $data['title'],
            description: $data['description'],
            category: $data['category'],
            price: (float) $data['price'],
            stock: $data['stock'],
            thumbnail: $data['thumbnail'],
        );
    }

    public function mapProductList(mixed $data): ProductListResponse
    {
        if (! is_array($data)
            || ! isset($data['products'], $data['total'], $data['skip'], $data['limit'])
            || ! is_array($data['products'])
            || ! is_int($data['total'])
            || ! is_int($data['skip'])
            || ! is_int($data['limit'])
        ) {
            throw new UnexpectedValueException('DummyJSON product list response has an unexpected structure.');
        }

        /** @var list<mixed> $products */
        $products = array_values($data['products']);

        return new ProductListResponse(
            products: array_map($this->mapProduct(...), $products),
            total: $data['total'],
            skip: $data['skip'],
            limit: $data['limit'],
        );
    }
}
