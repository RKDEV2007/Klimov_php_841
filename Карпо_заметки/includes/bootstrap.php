<?php
session_start();

$configPath = __DIR__ . '/../config.php';
if (!file_exists($configPath)) {
    die('Создай config.php на основе config.example.php');
}

$config = require $configPath;
$dsn = "mysql:host={$config['db_host']};port={$config['db_port']};dbname={$config['db_name']};charset=utf8mb4";

$pdo = new PDO($dsn, $config['db_user'], $config['db_pass'], [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

function jsonResponse(array $data, int $code = 200): void
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

function currentUserId(): ?int
{
    return isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;
}

function requireAuth(): int
{
    $uid = currentUserId();
    if (!$uid) {
        jsonResponse(['ok' => false, 'error' => 'unauthorized'], 401);
    }
    return $uid;
}
