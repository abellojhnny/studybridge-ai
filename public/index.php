<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/config/config.php';
require_once APP_PATH . '/core/App.php';

ob_start();

try {
    $app = new App();
    $app->dispatch();
} catch (Throwable $exception) {
    error_log('STUDYBRIDGE AI Application Error: ' . $exception->getMessage());

    if (APP_ENV === 'development') {
        http_response_code(500);
        echo '<h1>Application Error</h1>';
        echo '<pre>' . htmlspecialchars($exception->getMessage(), ENT_QUOTES, 'UTF-8') . '</pre>';
    } else {
        http_response_code(500);
        require APP_PATH . '/views/errors/500.php';
    }
}

$html = ob_get_clean();
$themeAssets = '<link href="' . htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8')
    . '/assets/css/theme.css" rel="stylesheet">'
    . '<script src="' . htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8')
    . '/assets/js/theme.js"></script>';

if (str_contains($html, '</head>')) {
    $html = str_replace('</head>', $themeAssets . '</head>', $html);
} else {
    $html .= $themeAssets;
}

echo $html;
