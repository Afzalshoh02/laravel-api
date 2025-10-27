<?php

return [
    'api' => [
        'key' => env('API_KEY', 'your_secret_api_key_123'),
        'rate_limit' => env('API_RATE_LIMIT', 60),
    ],

    'cache' => [
        'ttl' => [
            'sales' => env('CACHE_TTL_SALES', 300),
            'orders' => env('CACHE_TTL_ORDERS', 300),
            'stocks' => env('CACHE_TTL_STOCKS', 300),
            'incomes' => env('CACHE_TTL_INCOMES', 300),
        ],
    ],
];
