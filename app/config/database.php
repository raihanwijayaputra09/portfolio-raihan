<?php
declare(strict_types=1);

function db(): ?PDO
{
    static $pdo = null;
    static $failed = false;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    if ($failed) {
        return null;
    }

    $host = '192.168.1.4';
    $port = '3306';
   $database = 'portfolio_ehan';
    $username = 'root';
    $password = 'root123';

    $dsn = "mysql:host={$host};port={$port};dbname={$database};charset=utf8mb4";

    try {
        $pdo = new PDO($dsn, $username, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
        return $pdo;
    } catch (Throwable $exception) {
        $failed = true;
        error_log('Database connection failed: ' . $exception->getMessage());
        return null;
    }
}

function db_required(): PDO
{
    $pdo = db();
    if (!$pdo) {
        throw new RuntimeException('Database belum tersedia. Import database/schema.sql dan database/seed.sql terlebih dahulu.');
    }

    return $pdo;
}