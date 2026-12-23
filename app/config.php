<?php
// Defaults. To change them on a server, copy config.local.example.php to config.local.php.
$config = [
    // SQLite needs no setup. For MySQL: 'mysql:host=localhost;dbname=NAME;charset=utf8mb4'
    'dsn' => getenv('KALPAK_DSN') ?: 'sqlite:' . dirname(__DIR__) . '/storage/kalpak.sqlite',
    'db_user' => null,
    'db_pass' => null,
    // Full site address, no trailing slash. Empty means: work it out from the request.
    'site_url' => '',
    // Sender for alert emails. Use an address on the site's own domain. Empty means noreply@<domain>.
    'mail_from' => '',
    'debug' => false,
];
if (is_file(__DIR__ . '/config.local.php')) {
    $config = array_merge($config, require __DIR__ . '/config.local.php');
}
return $config;
