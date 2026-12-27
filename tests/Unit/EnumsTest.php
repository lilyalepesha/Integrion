<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Enums\Integration\ProviderEnum;
use App\Enums\Integration\StatusEnum;
use PHPUnit\Framework\TestCase;

class EnumsTest extends TestCase
{
    public function test_integration_enums_are_autoloadable(): void
    {
        $this->assertTrue(enum_exists(ProviderEnum::class));
        $this->assertTrue(enum_exists(StatusEnum::class));
    }

    public function test_status_enum_label(): void
    {
        $this->assertSame('Active', StatusEnum::ACTIVE->label());
        $this->assertSame('Disabled', StatusEnum::DISABLED->label());
        $this->assertSame('Error', StatusEnum::ERROR->label());
    }
}
