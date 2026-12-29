<?php

declare(strict_types=1);

namespace App\Enums\Webhook;

enum EventStatusEnum: int
{
    case RECEIVED = 1;
    case PROCESSING = 2;
    case PROCESSED = 3;
    case FAILED = 4;
    case IGNORED = 5;
}
