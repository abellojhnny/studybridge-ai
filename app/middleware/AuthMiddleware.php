<?php

declare(strict_types=1);

/**
 * Authentication and role guards for protected routes.
 */
final class AuthMiddleware
{
    public static function requireLogin(): void
    {
        if (empty($_SESSION['user']['id'])) {
            $_SESSION['flash']['error'] = 'Please log in to continue.';
            header('Location: ' . BASE_URL . '/login');
            exit;
        }
    }

    public static function requireRole(array $roles): void
    {
        self::requireLogin();

        $role = (string) ($_SESSION['user']['role'] ?? '');
        if (!in_array($role, $roles, true)) {
            http_response_code(403);
            require APP_PATH . '/views/errors/403.php';
            exit;
        }
    }

    public static function guestOnly(): void
    {
        if (!empty($_SESSION['user']['id'])) {
            header('Location: ' . BASE_URL . '/dashboard');
            exit;
        }
    }

    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }
}
