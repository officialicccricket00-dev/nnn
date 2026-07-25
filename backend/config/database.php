<?php
use Illuminate\Support\Str;

$url = env('DATABASE_URL');
$parsed = $url ? parse_url($url) : [];

return [
    'default' => env('DB_CONNECTION', 'mysql'),
    'connections' => [
        'sqlite' => [
            'driver'   => 'sqlite',
            'url'      => env('DATABASE_URL'),
            'database' => env('DB_DATABASE', database_path('database.sqlite')),
            'prefix'   => '',
            'foreign_key_constraints' => env('DB_FOREIGN_KEYS', true),
        ],
        'mysql' => [
            'driver'     => 'mysql',
            'url'        => env('DATABASE_URL'),
            'host'       => env('DB_HOST', '127.0.0.1'),
            'port'       => env('DB_PORT', '3306'),
            'database'   => $parsed['path'] ? ltrim($parsed['path'],'/') : env('DB_DATABASE', 'lamlibaas'),
            'username'   => $parsed['user']  ?? env('DB_USERNAME', 'root'),
            'password'   => $parsed['pass']  ?? env('DB_PASSWORD', ''),
            'charset'    => 'utf8mb4',
            'collation'  => 'utf8mb4_unicode_ci',
            'prefix'     => '',
            'strict'     => true,
            'engine'     => null,
        ],
        'pgsql' => [
            'driver'   => 'pgsql',
            'url'      => env('DATABASE_URL'),
            'host'     => $parsed['host'] ?? env('DB_HOST', '127.0.0.1'),
            'port'     => $parsed['port'] ?? env('DB_PORT', '5432'),
            'database' => $parsed['path'] ? ltrim($parsed['path'],'/') : env('DB_DATABASE', 'lamlibaas'),
            'username' => $parsed['user'] ?? env('DB_USERNAME', 'postgres'),
            'password' => $parsed['pass'] ?? env('DB_PASSWORD', ''),
            'charset'  => 'utf8',
            'prefix'   => '',
            'schema'   => 'public',
            'sslmode'  => 'prefer',
        ],
    ],
    'migrations' => 'migrations',
    'redis' => [
        'client'  => env('REDIS_CLIENT', 'phpredis'),
        'default' => ['url'=>env('REDIS_URL'),'host'=>env('REDIS_HOST','127.0.0.1'),'password'=>env('REDIS_PASSWORD'),'port'=>env('REDIS_PORT','6379'),'database'=>env('REDIS_DB','0')],
        'cache'   => ['url'=>env('REDIS_URL'),'host'=>env('REDIS_HOST','127.0.0.1'),'password'=>env('REDIS_PASSWORD'),'port'=>env('REDIS_PORT','6379'),'database'=>env('REDIS_CACHE_DB','1')],
    ],
];
