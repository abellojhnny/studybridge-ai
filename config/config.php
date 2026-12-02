<?php
declare(strict_types=1);

/**
 * STUDYBRIDGE AI
 * Application Configuration
 */

// Load a local .env file when present. Apache/container environment variables take precedence.
$environmentFile = dirname(__DIR__) . '/.env';
if (is_file($environmentFile) && is_readable($environmentFile)) {
    foreach (file($environmentFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $line) {
        $line = trim($line);

        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
            continue;
        }

        [$name, $value] = array_map('trim', explode('=', $line, 2));
        $value = trim($value, " \t\n\r\0\x0B\"'");

        if ($name !== '' && getenv($name) === false) {
            putenv($name . '=' . $value);
            $_ENV[$name] = $value;
        }
    }
}

// Application information
define('APP_NAME', getenv('APP_NAME') ?: 'STUDYBRIDGE AI');
define('APP_VERSION', '1.0.0');
define('APP_ENV', getenv('APP_ENV') ?: 'development');

// Project paths
define('ROOT_PATH', dirname(__DIR__));
define('APP_PATH', ROOT_PATH . '/app');
define('CONFIG_PATH', ROOT_PATH . '/config');
define('DATABASE_PATH', ROOT_PATH . '/database');
define('STORAGE_PATH', ROOT_PATH . '/storage');

// Website URL
if (getenv('BASE_URL')) {
    $baseUrl = rtrim((string) getenv('BASE_URL'), '/');
} else {
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/');

    if (str_contains($scriptName, '/public/index.php')) {
        $baseUrl = $scheme . '://' . $host . '/studybridge-ai/public';
    } elseif (str_contains($scriptName, '/public/')) {
        $baseUrl = $scheme . '://' . $host . substr($scriptName, 0, (int) strpos($scriptName, '/public/') + 7);
    } else {
        $baseUrl = $scheme . '://' . $host;
    }
}
define('BASE_URL', $baseUrl);

// Database configuration
define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('DB_PORT') ?: '3306');
define('DB_NAME', getenv('DB_NAME') ?: 'studybridge_ai');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');

// Default timezone
date_default_timezone_set('Asia/Manila');

// Error reporting
if (APP_ENV === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
}

// Session configuration
if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
    ini_set('session.use_only_cookies', '1');
    ini_set('session.use_strict_mode', '1');
    session_start();
}
