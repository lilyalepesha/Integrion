<?php

declare(strict_types=1);

namespace App\Enums\Synchronization;

enum RunStatusEnum: int
{
    case PENDING = 1;
    case RUNNING = 2;
    case COMPLETED = 3;
    case FAILED = 4;
    case CANCELLED = 5;
}
