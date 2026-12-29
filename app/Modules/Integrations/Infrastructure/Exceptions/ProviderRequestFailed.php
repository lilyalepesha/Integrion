<?php

declare(strict_types=1);

namespace App\Modules\Integrations\Infrastructure\Exceptions;

use App\Enums\Integration\MethodEnum;
use App\Enums\Integration\ProviderEnum;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use RuntimeException;
use Throwable;

final class ProviderRequestFailed extends RuntimeException
{
    private const TRANSIENT_STATUSES = [408, 429, 500, 502, 503, 504];

    private const MAX_BODY_LENGTH = 1000;

    /**
     * @param  string|null  $responseBody  Raw provider response, may contain secrets or PII; do not log automatically.
     */
    public function __construct(
        public readonly ProviderEnum $provider,
        public readonly MethodEnum $method,
        public readonly string $url,
        public readonly ?int $statusCode,
        public readonly ?string $responseBody,
        string $message,
        ?Throwable $previous = null,
    ) {
        parent::__construct($message, $statusCode ?? 0, $previous);
    }

    public static function fromResponse(
        ProviderEnum $provider,
        MethodEnum $method,
        string $url,
        RequestException $exception,
    ): self {
        $response = $exception->response;

        return new self(
            provider: $provider,
            method: $method,
            url: $url,
            statusCode: $response->status(),
            responseBody: mb_substr($response->body(), 0, self::MAX_BODY_LENGTH),
            message: sprintf('%s %s failed with HTTP %d', $provider->value, $method->value, $response->status()),
            previous: $exception,
        );
    }

    public static function fromConnectionFailure(
        ProviderEnum $provider,
        MethodEnum $method,
        string $url,
        ConnectionException $exception,
    ): self {
        return new self(
            provider: $provider,
            method: $method,
            url: $url,
            statusCode: null,
            responseBody: null,
            message: sprintf('%s %s failed: %s', $provider->value, $method->value, $exception->getMessage()),
            previous: $exception,
        );
    }

    public function isConnectionFailure(): bool
    {
        return $this->statusCode === null;
    }

    public function isTransientFailure(): bool
    {
        return $this->statusCode !== null
            && in_array($this->statusCode, self::TRANSIENT_STATUSES, true);
    }

    /**
     * @return array<string, mixed>
     */
    public function context(): array
    {
        return [
            'provider' => $this->provider->value,
            'method' => $this->method->value,
            'url' => $this->url,
            'status_code' => $this->statusCode,
            'connection_failure' => $this->isConnectionFailure(),
            'transient_failure' => $this->isTransientFailure(),
        ];
    }
}
