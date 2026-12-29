<?php

declare(strict_types=1);

namespace App\Enums\Outbox;

enum MessageStatusEnum: int
{
    case PENDING = 1;
    case PROCESSING = 2;
    case PUBLISHED = 3;
    case FAILED = 4;
}
