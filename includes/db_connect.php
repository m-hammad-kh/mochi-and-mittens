<?php
declare(strict_types=1);

function db(): PDO
{
    static $connection = null;
    if ($connection instanceof PDO) {
        return $connection;
    }

    // Default XAMPP development settings. Override them with environment variables
    // if your MySQL server uses a different port, database, or account.
    $host = getenv('MOCHI_DB_HOST') ?: '127.0.0.1';
    $port = getenv('MOCHI_DB_PORT') ?: '3306';
    $database = getenv('MOCHI_DB_NAME') ?: 'groupX_store';
    $user = getenv('MOCHI_DB_USER') ?: 'root';
    $password = getenv('MOCHI_DB_PASSWORD') ?: '';

    $connection = new PDO(
        "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4",
        $user,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
    return $connection;
}
