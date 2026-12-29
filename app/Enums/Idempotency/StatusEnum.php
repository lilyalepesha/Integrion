<?php

declare(strict_types=1);

namespace App\Enums\Idempotency;

enum StatusEnum: int
{
    case PROCESSING = 1;
    case COMPLETED = 2;
    case FAILED = 3;
}
