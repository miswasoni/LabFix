<?php

function start_app_session(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        $isHttps = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';

        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'secure' => $isHttps,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);

        session_start();
    }
}

function is_authenticated(): bool
{
    return isset($_SESSION['user_id'], $_SESSION['user_role']);
}

function require_role(string $requiredRole, string $loginUrl = 'login.php', string $deniedUrl = 'login.php'): void
{
    start_app_session();

    if (!is_authenticated()) {
        header("Location: $loginUrl");
        exit();
    }

    if ($_SESSION['user_role'] !== $requiredRole) {
        header("Location: $deniedUrl");
        exit();
    }
}

function redirect_user_home(): void
{
    if (($_SESSION['user_role'] ?? '') === 'Admin') {
        header('Location: index.php');
        exit();
    }

    if (($_SESSION['user_role'] ?? '') === 'Student') {
        header('Location: student/dashboard.php');
        exit();
    }
}

function set_authenticated_user(array $user): void
{
    start_app_session();
    session_regenerate_id(true);

    $_SESSION['user_id'] = (int) $user['id'];
    $_SESSION['user_name'] = $user['name'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_role'] = $user['role'];
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function csrf_token(): string
{
    start_app_session();

    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function verify_csrf_token($submittedToken): bool
{
    $sessionToken = $_SESSION['csrf_token'] ?? '';

    return is_string($submittedToken)
        && is_string($sessionToken)
        && $sessionToken !== ''
        && hash_equals($sessionToken, $submittedToken);
}

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function posted_string(string $key): string
{
    $value = $_POST[$key] ?? '';

    return is_string($value) ? $value : '';
}

function queried_string(string $key): string
{
    $value = $_GET[$key] ?? '';

    return is_string($value) ? $value : '';
}
