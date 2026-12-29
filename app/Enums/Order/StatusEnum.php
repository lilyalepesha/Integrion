<?php

declare(strict_types=1);

namespace App\Enums\Order;

enum StatusEnum: int
{
    case PENDING = 1;
    case PROCESSING = 2;
    case COMPLETED = 3;
    case CANCELLED = 4;
    case FAILED = 5;
    case REFUNDED = 6;
}
