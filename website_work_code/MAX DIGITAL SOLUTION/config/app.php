<?php

declare(strict_types=1);

$debugValue = getenv('APP_DEBUG');
$debug = filter_var(
    $debugValue === false ? 'false' : $debugValue,
    FILTER_VALIDATE_BOOLEAN,
    FILTER_NULL_ON_FAILURE
);

if ($debug === null) {
    throw new RuntimeException('APP_DEBUG must be set to true or false.');
}

return [
    'name' => 'MAX DIGITAL SOLUTION',
    'tagline' => 'Your Vision. Our Digital Expertise.',
    'environment' => getenv('APP_ENV') ?: 'production',
    'debug' => $debug,
];
