<?php

declare(strict_types=1);

return [
    'name' => env('APP_NAME', 'Laravel'),
    'env' => env('APP_ENV', 'production'),
    'debug' => (bool) env('APP_DEBUG', false),
    'url' => env('APP_URL', 'http://localhost'),
    'timezone' => 'UTC',
    'locale' => 'en',
    'fallback_locale' => 'en',
    'faker_locale' => 'en_US',
    'cipher' => 'AES-256-CBC',
    'key' => env('APP_KEY'),
    'previous_keys' => [],
    'maintenance' => [
        'driver' => 'file',
    ],
    'task' => [
        'max_title_length' => (int) env('TASK_MAX_TITLE_LENGTH', 255),
        'max_description_length' => (int) env('TASK_MAX_DESCRIPTION_LENGTH', 1000),
        'max_slug_length' => (int) env('TASK_MAX_SLUG_LENGTH', 50),
    ],
];
