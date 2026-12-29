<?php

declare(strict_types=1);

namespace App\Enums\Integration;

enum ProviderEnum: string
{
    case DUMMYJSON = 'dummyjson';
    case WOOCOMMERCE = 'woocommerce';
    case STRIPE = 'stripe';
}
