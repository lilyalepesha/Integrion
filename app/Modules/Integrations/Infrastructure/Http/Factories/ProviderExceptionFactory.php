<?php

declare(strict_types=1);

namespace App\Modules\Integrations\Infrastructure\Http\Factories;

use App\Enums\Integration\MethodEnum;
use App\Enums\Integration\ProviderEnum;
use App\Modules\Integrations\Infrastructure\Exceptions\ProviderRequestFailed;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Throwable;

final readonly class ProviderExceptionFactory
{
    /**
     * @throws Throwable
     */
    public static function create(
        Throwable $exception,
        ProviderEnum $provider,
        MethodEnum $method,
        string $url,
    ): ProviderRequestFailed {
        return match (true) {
            $exception instanceof RequestException => ProviderRequestFailed::fromResponse(
                $provider,
                $method,
                $url,
                $exception,
            ),

            $exception instanceof ConnectionException => ProviderRequestFailed::fromConnectionFailure(
                $provider,
                $method,
                $url,
                $exception,
            ),

            default => throw $exception,
        };
    }
}
