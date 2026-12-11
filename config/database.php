<?php

/*
 * PawMart talks to MySQL exclusively through PDO (see App\Core\Database).
 * Laravel's own query builder / Eloquent are intentionally NOT used for data access.
 */
return [
    'default' => 'mysql',

    'connections' => [
        'mysql' => [
            'driver'   => 'mysql',
            'host'     => env('DB_HOST', '127.0.0.1'),
            'port'     => (int) env('DB_PORT', 3306),
            'database' => env('DB_DATABASE', 'pawmart'),
            'username' => env('DB_USERNAME', 'root'),
            'password' => env('DB_PASSWORD', ''),
            'charset'  => 'utf8mb4',
            // Set DB_SSL=true for managed MySQL hosts that require TLS (Aiven, TiDB Cloud, ...).
            'ssl'      => filter_var(env('DB_SSL', false), FILTER_VALIDATE_BOOLEAN),
            'ssl_ca'   => env('DB_SSL_CA', '/etc/ssl/certs/ca-certificates.crt'),
        ],
    ],
];
