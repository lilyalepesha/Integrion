<?php

declare(strict_types=1);

namespace App\Enums\Integration;

enum StatusEnum: int
{
    case ACTIVE = 1;
    case DISABLED = 2;
    case ERROR = 3;

    public function label(): string
    {
        return match ($this) {
            self::ACTIVE => 'Active',
            self::DISABLED => 'Disabled',
            self::ERROR => 'Error',
        };
    }
}
