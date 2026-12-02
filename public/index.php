<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/config/config.php';
require_once APP_PATH . '/core/App.php';

try {
    $app = new App();
    $app->dispatch();
} catch (Throwable $exception) {
    error_log('STUDYBRIDGE AI Application Error: ' . $exception->getMessage());

    if (APP_ENV === 'development') {
        http_response_code(500);
        echo '<h1>Application Error</h1>';
        echo '<pre>' . htmlspecialchars($exception->getMessage(), ENT_QUOTES, 'UTF-8') . '</pre>';
        return;
    }

    http_response_code(500);
    require APP_PATH . '/views/errors/500.php';
}
