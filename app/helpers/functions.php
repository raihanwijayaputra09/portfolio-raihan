<?php
declare(strict_types=1);

function load_env_file(string $path): void
{
    if (!is_file($path)) {
        return;
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if (!$lines) {
        return;
    }

    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || strpos($line, '#') === 0 || strpos($line, '=') === false) {
            continue;
        }

        [$key, $value] = explode('=', $line, 2);
        $key = trim($key);
        $value = trim($value);

        if ((str_starts_with($value, '"') && str_ends_with($value, '"')) ||
            (str_starts_with($value, "'") && str_ends_with($value, "'"))) {
            $value = substr($value, 1, -1);
        }

        $_ENV[$key] = $value;
        putenv($key . '=' . $value);
    }
}

function env_value(string $key, $default = null)
{
    if (array_key_exists($key, $_ENV)) {
        return $_ENV[$key];
    }

    $value = getenv($key);
    return $value === false ? $default : $value;
}

function env_bool(string $key, bool $default = false): bool
{
    $value = env_value($key);
    if ($value === null) {
        return $default;
    }

    return in_array(strtolower((string) $value), ['1', 'true', 'yes', 'on'], true);
}

function configure_error_handling(): void
{
    if (env_bool('APP_DEBUG', true)) {
        ini_set('display_errors', '1');
        error_reporting(E_ALL);
        return;
    }

    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
    ini_set('error_log', STORAGE_PATH . '/logs/php-error.log');
    error_reporting(0);
}

function start_secure_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    session_name((string) env_value('SESSION_NAME', 'raihan_portfolio_session'));
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function send_security_headers(): void
{
    if (headers_sent()) {
        return;
    }

    header('X-Frame-Options: SAMEORIGIN');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: geolocation=(), microphone=(), camera=()');
}

function app_url(string $path = ''): string
{
    $base = null;

    if (PHP_SAPI !== 'cli' && !empty($_SERVER['HTTP_HOST'])) {
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $script = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? ''));
        $project = basename(BASE_PATH);
        $needle = '/' . $project . '/';
        $position = strpos($script, $needle);
        $basePath = '';

        if ($position !== false) {
            $basePath = substr($script, 0, $position + strlen('/' . $project));
        }

        $base = $scheme . '://' . $_SERVER['HTTP_HOST'] . $basePath;
    }

    if ($base === null) {
        $base = rtrim((string) env_value('APP_URL', 'http://localhost/portfolio-ehan'), '/');
    }

    $base = rtrim($base, '/');
    $path = ltrim($path, '/');
    return $path === '' ? $base : $base . '/' . $path;
}

function asset_url(string $path): string
{
    return app_url('assets/' . ltrim($path, '/'));
}

function e($value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function redirect_to(string $path): void
{
    $target = preg_match('/^https?:\/\//', $path) ? $path : app_url($path);
    header('Location: ' . $target);
    exit;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(?string $token): bool
{
    return isset($_SESSION['csrf_token']) &&
        is_string($token) &&
        hash_equals($_SESSION['csrf_token'], $token);
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'][$type] = $message;
}

function flash(string $type): ?string
{
    if (empty($_SESSION['flash'][$type])) {
        return null;
    }

    $message = $_SESSION['flash'][$type];
    unset($_SESSION['flash'][$type]);
    return $message;
}

function old(string $key, $default = ''): string
{
    return (string) ($_SESSION['old'][$key] ?? $default);
}

function keep_old(array $data): void
{
    $_SESSION['old'] = $data;
}

function clear_old(): void
{
    unset($_SESSION['old']);
}

function current_ip(): string
{
    return substr($_SERVER['REMOTE_ADDR'] ?? '127.0.0.1', 0, 45);
}

function current_user_agent(): string
{
    return substr($_SERVER['HTTP_USER_AGENT'] ?? 'Unknown', 0, 255);
}

function slugify(string $value): string
{
    $value = strtolower(trim($value));
    $value = preg_replace('/[^a-z0-9]+/', '-', $value) ?? '';
    $value = trim($value, '-');
    return $value !== '' ? $value : 'item-' . time();
}

function checked($value): string
{
    return !empty($value) ? 'checked' : '';
}

function selected($current, $expected): string
{
    return (string) $current === (string) $expected ? 'selected' : '';
}

function split_stack(?string $stack): array
{
    if (!$stack) {
        return [];
    }

    return array_values(array_filter(array_map('trim', explode(',', $stack))));
}

function category_icon(?string $category): string
{
    $key = strtolower((string) $category);
    $icons = [
        'cyber security' => 'SEC',
        'security' => 'SEC',
        'programming' => 'DEV',
        'music' => 'GTR',
        'sport' => 'FTS',
        'organization' => 'ORG',
        'akademik' => 'EDU',
    ];

    return $icons[$key] ?? 'RW';
}

function accent_class(?string $accent): string
{
    $accent = strtolower((string) $accent);
    return in_array($accent, ['punk', 'cyan'], true) ? $accent . '-card' : '';
}
