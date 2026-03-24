<?php

declare(strict_types=1);

/**
 * Shared database connection for the frontend.
 * Reuses the admin's .env config and Database class.
 *
 * Usage: require_once __DIR__ . '/includes/db.php';
 *        Then use $pdo for queries.
 */

$adminPath = dirname(__DIR__) . '/admin';

require_once $adminPath . '/helpers.php';

load_env($adminPath . '/.env');

$dbConfig = [
    'driver'    => (string)env('DB_DRIVER', 'mysql'),
    'host'      => (string)env('DB_HOST', '127.0.0.1'),
    'port'      => (int)env('DB_PORT', 3306),
    'database'  => (string)env('DB_DATABASE', 'azmall'),
    'username'  => (string)env('DB_USERNAME', 'root'),
    'password'  => (string)env('DB_PASSWORD', ''),
    'charset'   => (string)env('DB_CHARSET', 'utf8mb4'),
    'collation' => (string)env('DB_COLLATION', 'utf8mb4_unicode_ci'),
];

require_once $adminPath . '/lib/Database.php';

$pdo = Azmall\Admin\Database::make($dbConfig);
