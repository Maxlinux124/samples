<?php

declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';

$routes = require dirname(__DIR__) . '/routes/web.php';
$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);

header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
if (str_starts_with($path ?? '', '/admin')) {
    header('Cache-Control: no-store, private');
}

if (!is_string($path)) {
    http_response_code(400);
    header('Content-Type: text/plain; charset=UTF-8');
    echo "Bad request.\n";
    exit;
}

$path = rawurldecode($path);
if ($path !== '/') {
    $path = rtrim($path, '/');
}

$handler = $routes[$method . ' ' . $path] ?? null;
if ($handler === null) {
    http_response_code(404);
    header('Content-Type: text/plain; charset=UTF-8');
    echo "Not found.\n";
    exit;
}

$handler();
