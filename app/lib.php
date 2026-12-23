<?php
declare(strict_types=1);

const STATUSES = ['new' => 'New', 'contacted' => 'Contacted', 'discussion' => 'In discussion', 'confirmed' => 'Confirmed', 'cancelled' => 'Cancelled'];
const KINDS = ['tour' => 'Tour package', 'cab' => 'Cab', 'group' => 'Group tour', 'ayurveda' => 'Ayurveda', 'custom' => 'Custom trip', 'contact' => 'Message'];
const BOOKING_KINDS = ['tour', 'cab', 'group', 'ayurveda'];
const TRIP_TYPES = ['oneway' => 'One way', 'round' => 'Round trip', 'airport' => 'Airport transfer', 'local' => 'Local, by the day'];
const CATEGORIES = ['hills' => 'Hill stations', 'backwaters' => 'Backwaters', 'beaches' => 'Beaches', 'culture' => 'Culture', 'wildlife' => 'Wildlife and nature'];

function config(string $key)
{
    static $c;
    $c ??= require __DIR__ . '/config.php';
    return $c[$key] ?? null;
}

/* ---------- Database ---------- */

function db(): PDO
{
    static $pdo;
    if (!$pdo) {
        $pdo = new PDO(config('dsn'), config('db_user'), config('db_pass'), [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
        if (is_sqlite($pdo)) {
            $pdo->exec('PRAGMA journal_mode=WAL; PRAGMA busy_timeout=5000; PRAGMA foreign_keys=ON');
        }
        require_once __DIR__ . '/install.php';
        install($pdo);
    }
    return $pdo;
}

function is_sqlite(PDO $pdo): bool
{
    return $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'sqlite';
}

function q(string $sql, array $args = []): PDOStatement
{
    $st = db()->prepare($sql);
    $st->execute($args);
    return $st;
}

function rows(string $sql, array $args = []): array { return q($sql, $args)->fetchAll(); }
function row(string $sql, array $args = []): ?array { return q($sql, $args)->fetch() ?: null; }
function val(string $sql, array $args = []) { return q($sql, $args)->fetchColumn(); }

/** Table and column names always come from code, never from a request. */
function insert(string $table, array $data): int
{
    $cols = array_keys($data);
    q("INSERT INTO $table (" . implode(',', $cols) . ') VALUES (' . implode(',', array_fill(0, count($cols), '?')) . ')', array_values($data));
    return (int) db()->lastInsertId();
}

function update(string $table, int $id, array $data): void
{
    $set = implode(',', array_map(fn($c) => "$c=?", array_keys($data)));
    q("UPDATE $table SET $set WHERE id=?", [...array_values($data), $id]);
}

function now(): string { return date('Y-m-d H:i:s'); }

function setting(string $key, string $default = ''): string
{
    static $all;
    if ($all === null || $key === '__reload') {
        $all = array_column(rows('SELECT k, v FROM settings'), 'v', 'k');
    }
    $v = (string) ($all[$key] ?? '');
    return $v === '' ? $default : $v;
}

function set_setting(string $key, string $value): void
{
    q('DELETE FROM settings WHERE k=?', [$key]);
    q('INSERT INTO settings (k, v) VALUES (?, ?)', [$key, $value]);
}

/* ---------- Output ---------- */

function e($s): string { return htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

function base_path(): string
{
    static $b;
    return $b ??= rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
}

function url(string $path = '/'): string { return base_path() . '/' . ltrim($path, '/'); }

function site_url(string $path = '/'): string
{
    $root = config('site_url');
    if (!$root) {
        $https = ($_SERVER['HTTPS'] ?? '') === 'on' || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
        $host = preg_replace('/[^A-Za-z0-9.:\-]/', '', $_SERVER['HTTP_HOST'] ?? 'localhost');
        $root = ($https ? 'https' : 'http') . '://' . $host . base_path();
    }
    return $root . '/' . ltrim($path, '/');
}

function asset(string $path): string
{
    $file = PUBLIC_DIR . '/assets/' . $path;
    return url('assets/' . $path) . (is_file($file) ? '?v=' . substr(md5_file($file), 0, 8) : '');
}

/** Stored image paths are relative to the public folder, e.g. "uploads/x.webp". */
function img(string $path, string $alt, string $attrs = '', string $sizes = '(max-width: 700px) 100vw, 50vw'): string
{
    $path = $path ?: 'assets/img/photos/alleppey.webp';
    $small = preg_replace('/\.webp$/', '-sm.webp', $path);
    $set = '';
    if ($small !== $path && is_file(PUBLIC_DIR . '/' . $small)) {
        $set = ' srcset="' . e(url($small)) . ' 800w, ' . e(url($path)) . ' 1600w" sizes="' . e($sizes) . '"';
    }
    $attrs = str_contains($attrs, 'loading=') ? $attrs : trim($attrs . ' loading="lazy"');
    return '<img src="' . e(url($path)) . '"' . $set . ' alt="' . e($alt) . '" ' . $attrs . ' decoding="async">';
}

/** What a stock photo shows, who took it, and its licence; null for anything uploaded. */
function photo_info(string $path): ?array
{
    static $all;
    $all ??= require __DIR__ . '/photos.php';
    return $all[basename($path, '.webp')] ?? null;
}

/** "munnar,alleppey" as destination names. */
function place_names(?string $slugs): array
{
    static $names;
    $names ??= array_column(rows('SELECT slug, name FROM destinations'), 'name', 'slug');
    return array_values(array_filter(array_map(fn($s) => $names[$s] ?? '', explode(',', (string) $slugs))));
}

/** "September to May" as 9,10,11,12,1,2,3,4,5; empty when the text is not two months. */
function months(?string $text): string
{
    $m = array_map('strtolower', ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December']);
    if (!preg_match('/^\s*(\w+)\s+to\s+(\w+)\s*$/i', (string) $text, $x)) {
        return '';
    }
    $a = array_search(strtolower($x[1]), $m, true);
    $b = array_search(strtolower($x[2]), $m, true);
    if ($a === false || $b === false) {
        return '';
    }
    return implode(',', array_map(fn($i) => $i % 12 + 1, range($a, $b < $a ? $b + 12 : $b)));
}

function lines(?string $text): array
{
    return array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $text)), 'strlen'));
}

/** "Title | text" lines, used for itineraries. */
function pairs(?string $text): array
{
    return array_map(fn($l) => array_pad(array_map('trim', explode('|', $l, 2)), 2, ''), lines($text));
}

function money($n): string
{
    $n = (string) (int) $n;
    if (strlen($n) > 3) {
        $n = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', substr($n, 0, -3)) . ',' . substr($n, -3);
    }
    return '₹' . $n;
}

function nice_date(?string $d, string $format = 'j M Y'): string
{
    $t = $d ? strtotime($d) : false;
    return $t ? date($format, $t) : '';
}

function duration(array $p): string
{
    $n = (int) $p['nights'];
    $d = (int) $p['days'];
    $out = $n ? $n . ($n === 1 ? ' night' : ' nights') . ', ' : '';
    return $d ? $out . $d . ($d === 1 ? ' day' : ' days') : 'Flexible length';
}

function digits(string $s): string { return preg_replace('/\D+/', '', $s); }

function phone_href(): string { return setting('phone') ? 'tel:+' . digits(setting('phone')) : url('contact'); }

function whatsapp(string $text = ''): string
{
    $n = digits(setting('whatsapp'));
    if (!$n) {
        return url('contact');
    }
    return "https://wa.me/$n" . ($text !== '' ? '?text=' . rawurlencode($text) : '');
}

function icon(string $n): string
{
    static $i = [
        'car' => 'M4 17v-4.500l2-6A2 2 0 0 1 8 5h8a2 2 0 0 1 2 1.500l2 6V17ZM4.500 12h15M6 17v2.500M18 17v2.500M7.500 14.500h1M15.500 14.500h1', 'map' => 'M9 5L3.500 7v12L9 17l6 2 5.500-2V5L15 7ZM9 5v12M15 7v12',
        'arrow' => 'M5 12h14M13 6l6 6-6 6', 'phone' => 'M6.5 3.5h3l1.5 4.5-2 1.5a12 12 0 0 0 5.500 5.500l1.500-2 4.500 1.500v3a2 2 0 0 1-2.200 2A17 17 0 0 1 4.500 5.700a2 2 0 0 1 2-2.200Z',
        'chat' => 'M4 20l1.300-4A8.200 8.200 0 1 1 8.200 18.800ZM9 9.500c0 3 2.500 5.500 5.500 5.500l1-1.700-2-1-1 .9a4.500 4.500 0 0 1-1.900-1.900l.9-1-1-2Z',
        'check' => 'M5 12.500l4.500 4.500L19 7.500', 'x' => 'M6 6l12 12M18 6L6 18', 'menu' => 'M4 7h16M4 12h16M4 17h10', 'pin' => 'M12 21s7-6.300 7-11.500a7 7 0 0 0-14 0C5 14.700 12 21 12 21ZM12 12a2.500 2.500 0 1 0 0-5 2.500 2.500 0 0 0 0 5Z',
        'calendar' => 'M5 6h14v14H5ZM5 10.500h14M9 3.500v4M15 3.500v4', 'users' => 'M9 11.500a3.500 3.500 0 1 0 0-7 3.500 3.500 0 0 0 0 7ZM3 20c0-3.300 2.700-5.500 6-5.500s6 2.200 6 5.500M16 5a3.500 3.500 0 0 1 0 6.500M17.500 14.800c2 .7 3.500 2.600 3.500 5.200',
        'clock' => 'M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18ZM12 7v5l3.500 2', 'heart' => 'M12 20S4 15 4 9.200A4.200 4.200 0 0 1 12 7a4.200 4.200 0 0 1 8 2.200C20 15 12 20 12 20Z',
        'bag' => 'M5 9h14v11H5ZM9 9V6a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v3', 'mail' => 'M4 6h16v12H4ZM4 7.500l8 6 8-6', 'share' => 'M12 15V4M8 7.500L12 4l4 3.500M5 12v8h14v-8', 'swap' => 'M7 4v14M3.500 14.500L7 18l3.500-3.500M17 20V6M13.500 9.500L17 6l3.500 3.500', 'search' => 'M11 18a7 7 0 1 0 0-14 7 7 0 0 0 0 14ZM16 16l4.500 4.500',
    ];
    return '<svg class="i" viewBox="0 0 24 24" aria-hidden="true"><path d="' . ($i[$n] ?? '') . '"/></svg>';
}

function render(string $view, array $data = [], int $status = 200): void
{
    http_response_code($status);
    extract($data, EXTR_SKIP);
    ob_start();
    require __DIR__ . "/views/$view.php";
    $content = ob_get_clean();
    require __DIR__ . '/views/' . (str_starts_with($view, 'admin/') ? 'admin/layout' : 'layout') . '.php';
}

function partial(string $view, array $data = []): void
{
    extract($data, EXTR_SKIP);
    require __DIR__ . "/views/$view.php";
}

function redirect(string $path): never
{
    header('Location: ' . url($path), true, 303);
    exit;
}

/* ---------- Session, CSRF, limits ---------- */

function start_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE || PHP_SAPI === 'cli') {
        return;
    }
    session_name('kalpak');
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'path' => base_path() . '/', 'secure' => str_starts_with(site_url(), 'https')]);
    session_start();
}

function csrf_field(): string
{
    start_session();
    $_SESSION['csrf'] ??= bin2hex(random_bytes(20));
    return '<input type="hidden" name="_csrf" value="' . $_SESSION['csrf'] . '">';
}

function csrf_ok(): bool
{
    start_session();
    return isset($_SESSION['csrf']) && is_string($_POST['_csrf'] ?? null) && hash_equals($_SESSION['csrf'], $_POST['_csrf']);
}

function flash(?string $msg = null): ?string
{
    start_session();
    if ($msg !== null) {
        $_SESSION['flash'] = $msg;
        return null;
    }
    $m = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $m;
}

/** True when this visitor has done $what more than $max times in $minutes. Counts this call. */
function limited(string $what, int $max, int $minutes): bool
{
    $key = $what . ':' . hash('sha256', ($_SERVER['REMOTE_ADDR'] ?? '') . config('dsn'));
    q('DELETE FROM hits WHERE at < ?', [time() - 86400]);
    $n = (int) val('SELECT COUNT(*) FROM hits WHERE k=? AND at > ?', [$key, time() - $minutes * 60]);
    insert('hits', ['k' => $key, 'at' => time()]);
    return $n >= $max;
}

/* ---------- Email ---------- */

function send_mail(string $to, string $subject, string $body, string $reply = ''): bool
{
    if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
        return false;
    }
    $host = preg_replace('/^www\./', '', (string) parse_url(site_url(), PHP_URL_HOST));
    $from = config('mail_from') ?: "noreply@$host";
    $headers = ['From' => "Kalpak Holidays <$from>", 'MIME-Version' => '1.0', 'Content-Type' => 'text/plain; charset=UTF-8', 'Content-Transfer-Encoding' => '8bit'];
    if (filter_var($reply, FILTER_VALIDATE_EMAIL)) {
        $headers['Reply-To'] = $reply;
    }
    $subject = '=?UTF-8?B?' . base64_encode(preg_replace('/[\r\n]+/', ' ', $subject)) . '?=';
    $ok = @mail($to, $subject, $body, $headers);
    if (!$ok) {
        error_log(date('c') . " email to $to was not accepted by the server\n", 3, dirname(__DIR__) . '/storage/mail.log');
    }
    return $ok;
}

/* ---------- Places for the cab route map ---------- */

function places(): array
{
    // name => [lat, lng, 1 when the last stretch is a hill road]
    return [
        'Kochi Airport (COK)' => [10.152, 76.392, 0], 'Trivandrum Airport (TRV)' => [8.482, 76.920, 0], 'Calicut Airport (CCJ)' => [11.137, 75.955, 0], 'Kannur Airport (CNN)' => [11.915, 75.547, 0],
        'Kochi' => [9.970, 76.285, 0], 'Trivandrum' => [8.507, 76.955, 0], 'Kozhikode' => [11.254, 75.781, 0], 'Kottayam' => [9.592, 76.522, 0], 'Palakkad' => [10.776, 76.654, 0], 'Guruvayur' => [10.594, 76.041, 0],
        'Munnar' => [10.089, 77.060, 1], 'Thekkady' => [9.603, 77.161, 1], 'Wayanad' => [11.610, 76.083, 1], 'Vagamon' => [9.686, 76.905, 1],
        'Alleppey' => [9.498, 76.339, 0], 'Kumarakom' => [9.617, 76.431, 0], 'Marari' => [9.601, 76.298, 0], 'Thrissur' => [10.525, 76.214, 0], 'Varkala' => [8.738, 76.716, 0], 'Kovalam' => [8.402, 76.979, 0],
    ];
}

function map_xy(float $lat, float $lng): array
{
    return [round(($lng - 74.863038) * 0.983255 * 222.03846, 1), round((12.79508 - $lat) * 222.03846, 1)];
}
