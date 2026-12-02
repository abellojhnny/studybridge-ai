<?php

declare(strict_types=1);

$requestedPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$documentRoot = __DIR__;
$requestedFile = realpath($documentRoot . '/' . ltrim($requestedPath, '/'));

if ($requestedFile !== false
    && str_starts_with($requestedFile, realpath($documentRoot) ?: $documentRoot)
    && is_file($requestedFile)
) {
    return false;
}

require __DIR__ . '/index.php';
