<?php

$envFile = dirname(__DIR__, 2) . '/.env';
if (!file_exists($envFile)) {
    return;
}

$lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
foreach ($lines as $line) {
    $line = trim($line);
    if ($line === '' || str_starts_with($line, '#')) {
        continue;
    }

    [$name, $value] = array_map('trim', explode('=', $line, 2));
    $value = trim($value, "\"'");

    if (!array_key_exists($name, $_ENV)) {
        $_ENV[$name] = $value;
    }

    if (!array_key_exists($name, $_SERVER)) {
        $_SERVER[$name] = $value;
    }
}
