<?php

return [

    'reviews_per_page' => 50,

    'review_cap' => (int) env('YANDEX_REVIEW_CAP', 600),

    'base_url' => env('YANDEX_BASE_URL', 'https://yandex.com'),

    'seed' => [
        'email' => env('SEED_USER_EMAIL', 'test@example.com'),
        'password' => env('SEED_USER_PASSWORD', 'password'),
    ],

    'parser' => [
        'timeout' => (int) env('YANDEX_PARSER_TIMEOUT', 25),
        'page_delay_ms' => (int) env('YANDEX_PARSER_PAGE_DELAY_MS', 400),
        'min_html_length' => 1000,
        'user_agent' => env(
            'YANDEX_PARSER_USER_AGENT',
            'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/128.0.0.0 Safari/537.36',
        ),
        'proxy' => env('YANDEX_HTTP_PROXY'),
    ],

];
