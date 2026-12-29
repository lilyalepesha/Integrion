<?php

declare(strict_types=1);

return [
    'dummy_json' => [
        'base_url' => env('DUMMY_BASE_URL', 'https://dummyjson.com'),
        'timeout' => (float) env('DUMMY_TIMEOUT', 10),
        'connection_timeout' => (float) env('DUMMY_CONNECTION_TIMEOUT', 10),
    ],
];
