<?php

declare(strict_types=1);

return [
    'app' => [
        'name' => env('APP_NAME', 'Pustaka DPR'),
        'env' => env('APP_ENV', 'production'),
        'debug' => (bool) env('APP_DEBUG', false),
        'url' => env('APP_URL', 'http://localhost:8000'),
        'timezone' => env('APP_TIMEZONE', 'Asia/Jakarta'),
    ],

    'db' => [
        'host' => env('DB_HOST', '127.0.0.1'),
        'port' => (int) env('DB_PORT', 5432),
        'database' => env('DB_DATABASE', 'spk_ebook_dpr'),
        'username' => env('DB_USERNAME', 'postgres'),
        'password' => (string) env('DB_PASSWORD', ''),
    ],

    'session' => [
        'name' => env('SESSION_NAME', 'pustakadpr_session'),
        'lifetime' => (int) env('SESSION_LIFETIME', 120),
    ],

    'uploads' => [
        'max_size' => 2 * 1024 * 1024,
        'csv_mime' => [
            'text/csv',
            'text/plain',
            'application/csv',
            'application/vnd.ms-excel',
            'application/octet-stream',
        ],
    ],
];
