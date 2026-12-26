<?php
declare(strict_types=1);

session_start();

function env_value(string $key, string $default = ''): string
{
    $value = getenv($key);
    return $value === false ? $default : $value;
}

function db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $host = env_value('DB_HOST', '127.0.0.1');
    $port = env_value('DB_PORT', '3306');
    $name = env_value('DB_NAME', 'gov_schemes');
    $user = env_value('DB_USER', 'root');
    $password = env_value('DB_PASSWORD', '');
    $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $host, $port, $name);

    $pdo = new PDO(
        $dsn,
        $user,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );

    return $pdo;
}

function redirect(string $path): void
{
    header('Location: ' . $path);
    exit;
}

function require_user(): void
{
    if (empty($_SESSION['user_id'])) {
        redirect('login.php');
    }
}

function require_admin(): void
{
    if (empty($_SESSION['admin_email'])) {
        redirect('admin_login.php');
    }
}

function h(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function badge_class(string $status): string
{
    return match ($status) {
        'Approved' => 'success',
        'Rejected' => 'danger',
        default => 'warning',
    };
}
