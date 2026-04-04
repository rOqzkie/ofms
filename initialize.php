<?php

// Load environment variables from .env file
function loadEnv(string $path): void {
    if (!file_exists($path)) return;
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        // Skip comments
        if (str_starts_with(trim($line), '#')) continue;
        if (!str_contains($line, '=')) continue;
        [$key, $value] = explode('=', $line, 2);
        $key   = trim($key);
        $value = trim($value);
        if ($key === '') continue;
        // Strip surrounding quotes from value
        if (preg_match('/^(["\'])(.*)\\1$/', $value, $m)) {
            $value = $m[2];
        }
        if (!array_key_exists($key, $_ENV)) {
            putenv("$key=$value");
            $_ENV[$key]    = $value;
            $_SERVER[$key] = $value;
        }
    }
}

loadEnv(__DIR__ . '/.env');

if(!defined('base_url')) define('base_url', getenv('BASE_URL') ?: 'http://localhost/ofms/');
if(!defined('base_app')) define('base_app', str_replace('\\','/',__DIR__).'/');
if(!defined('DB_SERVER'))   define('DB_SERVER',   getenv('DB_SERVER')   ?: 'localhost');
if(!defined('DB_USERNAME')) define('DB_USERNAME', getenv('DB_USERNAME') ?: 'root');
if(!defined('DB_PASSWORD')) define('DB_PASSWORD', getenv('DB_PASSWORD') !== false ? getenv('DB_PASSWORD') : '');
if(!defined('DB_NAME'))     define('DB_NAME',     getenv('DB_NAME')     ?: 'ofms_db');

?>