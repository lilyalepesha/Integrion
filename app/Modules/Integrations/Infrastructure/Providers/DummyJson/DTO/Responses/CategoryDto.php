<?php

declare(strict_types=1);

namespace App\Modules\Integrations\Infrastructure\Providers\DummyJson\DTO\Responses;

use UnexpectedValueException;

final readonly class CategoryDto
{
    public function __construct(
        public string $slug,
        public string $name,
        public string $url,
    ) {}

    public static function fromArray(mixed $data): self
    {
        if (! is_array($data)
            || ! isset($data['slug'], $data['name'], $data['url'])
            || ! is_string($data['slug'])
            || ! is_string($data['name'])
            || ! is_string($data['url'])
        ) {
            throw new UnexpectedValueException('DummyJSON category response has an unexpected structure.');
        }

        return new self(
            slug: $data['slug'],
            name: $data['name'],
            url: $data['url'],
        );
    }
}
