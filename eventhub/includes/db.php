<?php
// Creates one shared PDO connection to MySQL.
require_once __DIR__ . '/config.php';

function db()
{
    static $pdo = null; // reuse the same connection during one request

    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // throw on SQL errors
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // rows as arrays
            PDO::ATTR_EMULATE_PREPARES   => false,                  // real prepared statements
        ]);
    }
    return $pdo;
}
