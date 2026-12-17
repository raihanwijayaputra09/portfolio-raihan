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

    $host = (string) env_value('DB_HOST', 'sql302.infinityfree.com');
    $port = (string) env_value('DB_PORT', '3306');
    $database = (string) env_value('DB_DATABASE', 'if0_42030752_ehan');
    $username = (string) env_value('DB_USERNAME', 'if0_42030752');
    $password = (string) env_value('DB_PASSWORD', '5sWlHn2QbRK');

    $dsn = "mysql:host={$host};port={$port};dbname={$database};charset=utf8mb4";

    try {
        $pdo = new PDO($dsn, $username, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_TIMEOUT => 3,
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
        throw new RuntimeException('Database belum tersedia. Periksa konfigurasi .env lalu import database/schema.sql dan database/seed.sql terlebih dahulu.');
    }

    return $pdo;
}
