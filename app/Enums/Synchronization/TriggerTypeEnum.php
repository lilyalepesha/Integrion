<?php

declare(strict_types=1);

namespace App\Enums\Synchronization;

enum TriggerTypeEnum: int
{
    case MANUAL = 1;
    case SCHEDULED = 2;
    case SYSTEM = 3;
}
