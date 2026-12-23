<?php
declare(strict_types=1);

const PUBLIC_DIR = __DIR__;
// On cPanel, "app" sits beside public_html. KALPAK_APP can point somewhere else.
define('APP_DIR', getenv('KALPAK_APP') ?: dirname(__DIR__) . '/app');

if (PHP_SAPI === 'cli-server') {
    $file = __DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if (is_file($file) && !str_ends_with($file, '.php')) {
        return false;
    }
    $_SERVER['SCRIPT_NAME'] = '/index.php';
}

date_default_timezone_set('Asia/Kolkata');
mb_internal_encoding('UTF-8');
require APP_DIR . '/lib.php';
require APP_DIR . '/booking.php';
require APP_DIR . '/routes.php';

ini_set('display_errors', config('debug') ? '1' : '0');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');
header("Content-Security-Policy: default-src 'self'; img-src 'self' data:; style-src 'self' 'unsafe-inline'; frame-src https://www.google.com https://maps.google.com; object-src 'none'; base-uri 'self'; form-action 'self' https://wa.me; frame-ancestors 'self'");

try {
    $path = rawurldecode((string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
    $path = '/' . trim(substr($path, strlen(base_path())), '/');
    dispatch($_SERVER['REQUEST_METHOD'], $path);
} catch (Throwable $ex) {
    error_log((string) $ex);
    if (config('debug')) {
        throw $ex;
    }
    http_response_code(500);
    echo '<!doctype html><meta name="viewport" content="width=device-width"><title>Something went wrong</title><body style="font:18px/1.5 system-ui;padding:15vh 8vw"><h1>Something went wrong</h1><p>The page could not load. Please try again in a minute.</p>';
}
