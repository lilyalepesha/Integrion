<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\Integration\MethodEnum;
use App\Enums\Integration\ProviderEnum;
use App\Modules\Integrations\Infrastructure\Exceptions\ProviderRequestFailed;
use App\Modules\Integrations\Infrastructure\Providers\DummyJson\DTO\Requests\CreateProductData;
use App\Modules\Integrations\Infrastructure\Providers\DummyJson\DTO\Requests\ProductQuery;
use App\Modules\Integrations\Infrastructure\Providers\DummyJson\DTO\Requests\UpdateProductData;
use App\Modules\Integrations\Infrastructure\Providers\DummyJson\DTO\Responses\CategoryDto;
use App\Modules\Integrations\Infrastructure\Providers\DummyJson\DTO\Responses\ProductDto;
use App\Modules\Integrations\Infrastructure\Providers\DummyJson\DTO\Responses\ProductListResponse;
use App\Modules\Integrations\Infrastructure\Providers\DummyJson\DummyJsonClient;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Request;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use InvalidArgumentException;
use LogicException;
use Tests\TestCase;
use UnexpectedValueException;

class DummyJsonClientTest extends TestCase
{
    public function test_returns_typed_product_list_on_success(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'dummyjson.com/products*' => Http::response([
                'products' => [$this->rawProduct()],
                'total' => 194,
                'skip' => 10,
                'limit' => 5,
            ]),
        ]);

        $page = app(DummyJsonClient::class)->products(new ProductQuery(limit: 5, skip: 10));

        $this->assertInstanceOf(ProductListResponse::class, $page);
        $this->assertInstanceOf(ProductDto::class, $page->products[0]);
        $this->assertSame(1, $page->products[0]->id);
        $this->assertSame(9.99, $page->products[0]->price);
        $this->assertSame(194, $page->total);
        $this->assertSame(10, $page->skip);
        $this->assertSame(5, $page->limit);
        Http::assertSentCount(1);
        Http::assertSent(fn (Request $request) => $request->method() === MethodEnum::GET->value
            && $request->url() === 'https://dummyjson.com/products?limit=5&skip=10'
            && $request->hasHeader('Accept', 'application/json'));
    }

    public function test_serializes_optional_query_filters(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'dummyjson.com/products*' => Http::response([
                'products' => [$this->rawProduct()],
                'total' => 194,
                'skip' => 0,
                'limit' => 5,
            ]),
        ]);

        app(DummyJsonClient::class)->products(new ProductQuery(
            limit: 5,
            select: ['title', 'price'],
            sortBy: 'price',
            order: 'desc',
        ));

        Http::assertSent(fn (Request $request) => $request->url() === 'https://dummyjson.com/products?limit=5&skip=0&select=title%2Cprice&sortBy=price&order=desc');
    }

    public function test_returns_typed_product_on_success(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'dummyjson.com/products/1' => Http::response($this->rawProduct()),
        ]);

        $product = app(DummyJsonClient::class)->product(1);

        $this->assertInstanceOf(ProductDto::class, $product);
        $this->assertSame(1, $product->id);
        $this->assertSame('Phone', $product->title);
        $this->assertSame('A phone', $product->description);
        $this->assertSame('smartphones', $product->category);
        $this->assertSame(9.99, $product->price);
        $this->assertSame(12, $product->stock);
        $this->assertSame('https://cdn.example.com/phone.webp', $product->thumbnail);
        Http::assertSentCount(1);
        Http::assertSent(fn (Request $request) => $request->url() === 'https://dummyjson.com/products/1');
    }

    public function test_returns_typed_categories_on_success(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'dummyjson.com/products/categories' => Http::response([
                ['slug' => 'beauty', 'name' => 'Beauty', 'url' => 'https://dummyjson.com/products/category/beauty'],
            ]),
        ]);

        $categories = app(DummyJsonClient::class)->categories();

        $this->assertInstanceOf(CategoryDto::class, $categories[0]);
        $this->assertSame('beauty', $categories[0]->slug);
        $this->assertSame('Beauty', $categories[0]->name);
        Http::assertSentCount(1);
    }

    public function test_creates_product_from_request_dto(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'dummyjson.com/products/add' => Http::response($this->rawProduct(id: 100), 201),
        ]);

        $product = app(DummyJsonClient::class)->createProduct(
            new CreateProductData('Phone', 'A phone', 9.99, 12, 'smartphones'),
        );

        $this->assertSame(100, $product->id);
        Http::assertSentCount(1);
        Http::assertSent(fn (Request $request) => $request->method() === MethodEnum::POST->value
            && $request->url() === 'https://dummyjson.com/products/add'
            && $request->data() === [
                'title' => 'Phone',
                'description' => 'A phone',
                'price' => 9.99,
                'stock' => 12,
                'category' => 'smartphones',
            ]);
    }

    public function test_updates_product_from_request_dto(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'dummyjson.com/products/1' => Http::response($this->rawProduct(price: 12.5)),
        ]);

        $product = app(DummyJsonClient::class)->updateProduct(1, new UpdateProductData(price: 12.5, stock: 0));

        $this->assertSame(12.5, $product->price);
        Http::assertSentCount(1);
        Http::assertSent(fn (Request $request) => $request->method() === MethodEnum::PATCH->value
            && $request->url() === 'https://dummyjson.com/products/1'
            && $request->data() === ['price' => 12.5, 'stock' => 0]);
    }

    public function test_throws_non_transient_provider_exception_on_client_error(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'dummyjson.com/products*' => Http::response(['message' => 'Not found'], 404),
        ]);

        try {
            app(DummyJsonClient::class)->products();
            $this->fail('Expected ProviderRequestFailed was not thrown.');
        } catch (ProviderRequestFailed $exception) {
            $this->assertSame(ProviderEnum::DUMMYJSON, $exception->provider);
            $this->assertSame(MethodEnum::GET, $exception->method);
            $this->assertSame('products', $exception->url);
            $this->assertSame(404, $exception->statusCode);
            $this->assertSame('{"message":"Not found"}', $exception->responseBody);
            $this->assertFalse($exception->isConnectionFailure());
            $this->assertFalse($exception->isTransientFailure());
            $this->assertInstanceOf(RequestException::class, $exception->getPrevious());
            $this->assertSame([
                'provider' => 'dummyjson',
                'method' => 'GET',
                'url' => 'products',
                'status_code' => 404,
                'connection_failure' => false,
                'transient_failure' => false,
            ], $exception->context());
        }

        Http::assertSentCount(1);
    }

    public function test_marks_server_error_as_transient_failure_without_retrying(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'dummyjson.com/products/1' => Http::response(['message' => 'Unavailable'], 503),
        ]);

        try {
            app(DummyJsonClient::class)->product(1);
            $this->fail('Expected ProviderRequestFailed was not thrown.');
        } catch (ProviderRequestFailed $exception) {
            $this->assertSame(503, $exception->statusCode);
            $this->assertSame('products/1', $exception->url);
            $this->assertFalse($exception->isConnectionFailure());
            $this->assertTrue($exception->isTransientFailure());
        }

        Http::assertSentCount(1);
    }

    public function test_reports_connection_failure_without_claiming_transient_failure(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'dummyjson.com/products*' => Http::failedConnection('Connection timed out'),
        ]);

        try {
            app(DummyJsonClient::class)->products();
            $this->fail('Expected ProviderRequestFailed was not thrown.');
        } catch (ProviderRequestFailed $exception) {
            $this->assertNull($exception->statusCode);
            $this->assertTrue($exception->isConnectionFailure());
            $this->assertFalse($exception->isTransientFailure());
            $this->assertInstanceOf(ConnectionException::class, $exception->getPrevious());
        }

        Http::assertSentCount(1);
    }

    public function test_rethrows_unknown_exception_without_wrapping(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'dummyjson.com/products*' => static fn () => throw new LogicException('Unexpected client bug'),
        ]);

        try {
            app(DummyJsonClient::class)->products();
            $this->fail('Expected LogicException was not thrown.');
        } catch (LogicException $exception) {
            $this->assertSame('Unexpected client bug', $exception->getMessage());
        }
    }

    public function test_rejects_malformed_product_list_in_mapper(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'dummyjson.com/products*' => Http::response('<html>Proxy error</html>', 200),
        ]);

        $this->expectException(UnexpectedValueException::class);

        app(DummyJsonClient::class)->products();
    }

    public function test_rejects_malformed_category_in_dto(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'dummyjson.com/products/categories' => Http::response([['slug' => 'beauty']], 200),
        ]);

        $this->expectException(UnexpectedValueException::class);

        app(DummyJsonClient::class)->categories();
    }

    public function test_rejects_invalid_create_data_before_sending(): void
    {
        Http::preventStrayRequests();

        $this->expectException(InvalidArgumentException::class);

        new CreateProductData('', 'A phone', 9.99, 12, 'smartphones');
    }

    public function test_rejects_empty_update_data_before_sending(): void
    {
        Http::preventStrayRequests();

        $this->expectException(InvalidArgumentException::class);

        new UpdateProductData;
    }

    /**
     * @return array<string, mixed>
     */
    private function rawProduct(int $id = 1, float $price = 9.99): array
    {
        return [
            'id' => $id,
            'title' => 'Phone',
            'description' => 'A phone',
            'category' => 'smartphones',
            'price' => $price,
            'stock' => 12,
            'thumbnail' => 'https://cdn.example.com/phone.webp',
        ];
    }
}
