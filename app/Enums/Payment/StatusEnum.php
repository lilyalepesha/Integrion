<?php

declare(strict_types=1);

namespace App\Enums\Payment;

enum StatusEnum: int
{
    case PENDING = 1;
    case REQUIRES_ACTION = 2;
    case PROCESSING = 3;
    case SUCCEEDED = 4;
    case FAILED = 5;
    case CANCELLED = 6;
    case REFUNDED = 7;
}
