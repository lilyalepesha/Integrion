<?php

declare(strict_types=1);

namespace App\Modules\Integrations\Infrastructure\Providers\DummyJson\DTO\Requests;

use Illuminate\Contracts\Support\Arrayable;

final readonly class ProductQuery implements Arrayable
{
    /**
     * @param  int  $limit  Number of products per page.
     * @param  int  $skip  Number of products to skip.
     * @param  list<string>|null  $select  Fields to include in the response.
     * @param  string|null  $sortBy  Field used for sorting.
     * @param  'asc'|'desc'|null  $order  Sorting direction.
     */
    public function __construct(
        public int $limit = 30,
        public int $skip = 0,
        public ?array $select = null,
        public ?string $sortBy = null,
        public ?string $order = null,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'limit' => $this->limit,
            'skip' => $this->skip,
            'select' => !is_null($this->select)
                ? implode(',', $this->select)
                : null,
            'sortBy' => $this->sortBy,
            'order' => $this->order,
        ];
    }
}
