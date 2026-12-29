<?php

declare(strict_types=1);

namespace App\Modules\Integrations\Infrastructure\Providers\DummyJson;

use App\Enums\Integration\MethodEnum;
use App\Enums\Integration\ProviderEnum;
use App\Modules\Integrations\Infrastructure\Http\AbstractHttpClient;
use App\Modules\Integrations\Infrastructure\Providers\DummyJson\DTO\Requests\CreateProductData;
use App\Modules\Integrations\Infrastructure\Providers\DummyJson\DTO\Requests\ProductQuery;
use App\Modules\Integrations\Infrastructure\Providers\DummyJson\DTO\Requests\UpdateProductData;
use Illuminate\Http\Client\Response;
use Throwable;

final readonly class DummyJsonClient extends AbstractHttpClient
{
    /**
     * @param ProductQuery $query
     * @return Response
     * @throws Throwable
     */
    public function products(ProductQuery $query): Response
    {
        return $this->send(
            MethodEnum::GET,
            EndpointEnum::PRODUCTS->value,
            ['query' => $query->toArray()]
        );
    }

    /**
     * @throws Throwable
     */
    public function product(int $id): Response
    {
        return $this->send(
            MethodEnum::GET,
            sprintf(EndpointEnum::PRODUCT->value, $id),
        );
    }

    /**
     * @throws Throwable
     */
    public function searchProducts(
        string $search,
        ProductQuery $query,
    ): Response
    {
        return $this->send(
            MethodEnum::GET,
            EndpointEnum::SEARCH_PRODUCTS->value,
            [
                'query' => [
                    'q' => $search,
                    ...$query->toArray(),
                ],
            ],
        );
    }

    /**
     * @param string $category
     * @param ProductQuery $query
     * @return Response
     * @throws Throwable
     */
    public function productsByCategory(
        string $category,
        ProductQuery $query
    ): Response
    {
        return $this->send(
            MethodEnum::GET,
            sprintf(EndpointEnum::PRODUCTS_BY_CATEGORY->value, rawurldecode($category)),
            ['query' => $query->toArray()]
        );
    }

    /**
     * @return Response
     * @throws Throwable
     */
    public function categoryList(): Response
    {
        return $this->send(MethodEnum::GET, EndpointEnum::CATEGORY_LIST->value);
    }

    /**
     * @param CreateProductData $data
     * @return Response
     * @throws Throwable
     */
    public function createProduct(CreateProductData $data): Response
    {
        return $this->send(
            MethodEnum::POST,
            EndpointEnum::CREATE_PRODUCT->value,
            ['json' => $data->toArray()]
        );
    }

    /**
     * @param int $id
     * @param UpdateProductData $data
     * @return Response
     * @throws Throwable
     */
    public function updateProduct(int $id, UpdateProductData $data): Response
    {
        return $this->send(
            MethodEnum::PATCH,
            sprintf(EndpointEnum::PRODUCT->value, $id),
            ['json' => $data->toArray()],
        );
    }

    /**
     * @param int $id
     * @return Response
     * @throws Throwable
     */
    public function deleteProduct(int $id): Response
    {
        return $this->send(MethodEnum::DELETE, sprintf(EndpointEnum::PRODUCT->value, $id));
    }

    protected function provider(): ProviderEnum
    {
        return ProviderEnum::DUMMYJSON;
    }
}
