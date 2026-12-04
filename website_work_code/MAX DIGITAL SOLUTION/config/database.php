<?php

declare(strict_types=1);

return static function (): PDO {
    $host = getenv('DB_HOST');
    $database = getenv('DB_DATABASE');
    $username = getenv('DB_USERNAME');
    $password = getenv('DB_PASSWORD');
    $port = getenv('DB_PORT');

    if ($host === false || $host === '') {
        throw new RuntimeException('DB_HOST must be configured.');
    }

    if ($database === false || $database === '') {
        throw new RuntimeException('DB_DATABASE must be configured.');
    }

    if ($username === false || $username === '') {
        throw new RuntimeException('DB_USERNAME must be configured.');
    }

    if ($port === false || $port === '') {
        $port = '3306';
    }

    if (!ctype_digit($port) || (int) $port < 1 || (int) $port > 65535) {
        throw new RuntimeException('DB_PORT must be a valid TCP port.');
    }

    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
        $host,
        $port,
        $database
    );

    return new PDO($dsn, $username, $password === false ? '' : $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
};
