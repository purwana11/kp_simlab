<?php
declare(strict_types=1);

$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$relativePath = rawurldecode(ltrim((string) $requestPath, '/\\'));
$publicPath = realpath(__DIR__);
$requestedFile = realpath(__DIR__ . DIRECTORY_SEPARATOR . $relativePath);

if (
    $publicPath !== false
    && $requestedFile !== false
    && is_file($requestedFile)
    && str_starts_with($requestedFile, $publicPath . DIRECTORY_SEPARATOR)
) {
    return false;
}

require __DIR__ . '/index.php';
