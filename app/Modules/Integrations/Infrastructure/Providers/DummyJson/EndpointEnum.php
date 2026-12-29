<?php

declare(strict_types=1);

namespace App\Modules\Integrations\Infrastructure\Providers\DummyJson;

enum EndpointEnum: string
{
    case PRODUCTS = '/products';
    case PRODUCT = '/products/%d';
    case SEARCH_PRODUCTS = '/products/search';
    case PRODUCTS_BY_CATEGORY = '/products/category/%s';
    case CATEGORIES = '/products/categories';
    case CATEGORY_LIST = '/products/category-list';
    case CREATE_PRODUCT = '/products/add';
}
