<?php

declare(strict_types=1);

namespace App\Modules\Integrations\Infrastructure\Http;

use App\Enums\Integration\MethodEnum;
use App\Enums\Integration\ProviderEnum;
use App\Modules\Integrations\Infrastructure\Exceptions\ProviderRequestFailed;
use App\Modules\Integrations\Infrastructure\Http\Factories\ProviderExceptionFactory;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use ReflectionClass;
use Throwable;

abstract readonly class AbstractHttpClient
{
    public function __construct(
        protected PendingRequest $request
    ) {}

    abstract protected function provider(): ProviderEnum;

    /**
     * @param  array<string, mixed>  $options
     *
     * @throws ProviderRequestFailed
     * @throws Throwable
     */
    protected function send(MethodEnum $method, string $url, array $options = []): Response
    {
        try {
            return $this->request
                ->send($method->value, $url, $options)
                ->throw();
        } catch (Throwable $exception) {
            throw ProviderExceptionFactory::create(
                $exception,
                $this->provider(),
                $method,
                $url,
            );
        }
    }
}
