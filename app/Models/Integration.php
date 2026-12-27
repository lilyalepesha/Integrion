<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\Integration\StatusEnum;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $name
 * @property string $provider
 * @property array<string, string>|null $credentials
 * @property array<string, mixed>|null $settings
 * @property StatusEnum $status
 */
#[Fillable(['name', 'provider', 'credentials', 'settings', 'status'])]
final class Integration extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'credentials' => 'encrypted:array',
            'settings' => 'array',
            'status' => StatusEnum::class,
        ];
    }
}
