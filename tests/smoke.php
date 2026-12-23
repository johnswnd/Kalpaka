<?php
// End-to-end check against a throwaway database. Run: php tests/smoke.php
declare(strict_types=1);
$root = dirname(__DIR__);
$db = tempnam(sys_get_temp_dir(), 'kalpak');
$jar = tempnam(sys_get_temp_dir(), 'jar');
unlink($db);
$port = 8791;
$server = proc_open([PHP_BINARY, '-S', "127.0.0.1:$port", '-t', "$root/public", "$root/public/index.php"], [1 => ['file', '/dev/null', 'w'], 2 => ['file', "$db.log", 'w']], $pipes, $root, ['KALPAK_DSN' => "sqlite:$db"] + getenv());
usleep(700000);
$fail = 0;
function ok(bool $c, string $what): void { global $fail; echo $c ? "ok    $what\n" : "FAIL  $what\n"; $fail += $c ? 0 : 1; }
function http(string $path, ?array $post = null): array
{
    global $port, $jar;
    $c = curl_init("http://127.0.0.1:$port$path");
    curl_setopt_array($c, [CURLOPT_RETURNTRANSFER => true, CURLOPT_COOKIEJAR => $jar, CURLOPT_COOKIEFILE => $jar, CURLOPT_PROXY => '', CURLOPT_HEADER => false]);
    if ($post !== null) {
        $files = array_filter($post, fn($v) => $v instanceof CURLFile);
        curl_setopt($c, CURLOPT_POSTFIELDS, $files ? $post : http_build_query($post));
    }
    $b = (string) curl_exec($c);
    $r = [curl_getinfo($c, CURLINFO_RESPONSE_CODE), $b, (string) curl_getinfo($c, CURLINFO_REDIRECT_URL)];
    curl_close($c);
    return $r;
}
function token(string $path): string { preg_match('/name="_csrf" value="([a-f0-9]+)"/', http($path)[1], $m); return $m[1] ?? ''; }

$pdo = null;
try {
    foreach (['/', '/packages', '/packages/munnar-tea-hills', '/destinations', '/destinations/munnar', '/cabs', '/ayurveda', '/group-tours', '/about', '/contact', '/book', '/track', '/privacy', '/credits', '/sitemap.xml', '/robots.txt'] as $p) {
        ok(http($p)[0] === 200, "page $p");
    }
    $home = http('/')[1];
    ok(strpos($home, 'data-door="d-tour"') < strpos($home, 'class="card"') && str_contains($home, 'data-door="d-cab"'), 'home starts with packages or cab');
    preg_match_all('#(?:src|data-zoom)="/(assets/[^"?]+)#', $home . http('/credits')[1] . http('/destinations/wayanad')[1], $pics);
    ok(!array_filter($pics[1], fn($f) => !is_file("$root/public/$f")), 'every picture exists');
    ok(str_contains($home, 'data-best="9,10,11,12,1,2,3,4,5"'), 'best months are worked out');
    ok(http('/packages/none')[0] === 404, 'missing package is a 404');
    ok(http('/admin')[2] !== '' && str_contains(http('/admin')[2], '/admin/setup'), 'admin asks for setup first');
    $pdo = new PDO("sqlite:$db", null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
    $day = date('Y-m-d', strtotime('+20 days'));
    $later = date('Y-m-d', strtotime('+25 days'));
    $who = ['name' => 'Test <b>Traveller</b>', 'phone' => '+91 90000 00001', 'email' => ''];
    $forms = [
        'tour' => ['package' => 'munnar-tea-hills', 'date' => $day, 'adults' => 2, 'children' => 1],
        'cab' => ['trip' => 'round', 'pickup' => 'Kochi', 'drop' => 'Munnar', 'date' => $day, 'return' => $later, 'time' => '09:30', 'passengers' => 4, 'vehicle' => 'suv'],
        'group' => ['place' => 'Vagamon', 'date' => $day, 'people' => 30, 'group' => 'Company'],
        'ayurveda' => ['package' => 'ayurveda-7-days', 'date' => $day, 'return' => $later, 'guests' => 2],
        'custom' => ['places' => ['munnar', 'marari'], 'date' => $day, 'days' => 6, 'guests' => 2],
        'contact' => ['message' => 'Hello there'],
    ];
    foreach ($forms as $k => $f) {
        $r = http('/book', ['_csrf' => token('/book'), 'kind' => $k] + $f + $who);
        ok($r[0] === 303 && str_ends_with($r[2], '/thanks'), "$k request is accepted");
    }
    $thanks = http('/thanks')[1];
    ok(str_contains($thanks, 'KH-'), 'reference is shown');
    ok((int) $pdo->query('SELECT COUNT(*) FROM bookings')->fetchColumn() === 6, 'all six are saved');
    $cab = $pdo->query("SELECT * FROM bookings WHERE kind='cab'")->fetch();
    ok($cab['subject'] === 'Kochi to Munnar' && json_decode($cab['details'], true)['Vehicle'] === 'SUV', 'cab details are saved');

    ok(http('/book', ['kind' => 'cab'] + $forms['cab'] + $who)[0] === 422, 'request without a token is refused');
    $r = http('/book', ['_csrf' => token('/book'), 'kind' => 'cab', 'date' => '2020-01-01', 'passengers' => 0] + $who);
    ok($r[0] === 422 && str_contains($r[1], 'This date has passed') && str_contains($r[1], 'Enter where we should pick you up'), 'bad fields are explained');
    $n = (int) $pdo->query('SELECT COUNT(*) FROM bookings')->fetchColumn();
    http('/book', ['_csrf' => token('/book'), 'kind' => 'tour', 'website' => 'spam'] + $forms['tour'] + $who);
    ok((int) $pdo->query('SELECT COUNT(*) FROM bookings')->fetchColumn() === $n, 'bot trap works');

    ok(str_contains(http('/track', ['_csrf' => token('/track'), 'ref' => strtolower($cab['ref']), 'phone' => '90000 00001'])[1], 'Kochi to Munnar'), 'status check finds the request');
    ok(!str_contains(http('/track', ['_csrf' => token('/track'), 'ref' => $cab['ref'], 'phone' => '9111111111'])[1], 'Kochi to Munnar'), 'status check needs the right phone');

    http('/admin/setup');
    $key = trim(file_get_contents("$root/storage/setup-key.txt"));
    $login = ['name' => 'Tester', 'email' => 'test@example.com', 'pass' => 'long-enough-pass'];
    ok(str_contains(http('/admin/setup', ['_csrf' => token('/admin/setup'), 'key' => 'wrong'] + $login)[1], 'setup key is not right'), 'wrong setup key is refused');
    ok(http('/admin/setup', ['_csrf' => token('/admin/setup'), 'key' => $key] + $login)[0] === 303, 'first login is created');
    ok(!is_file("$root/storage/setup-key.txt"), 'setup key is used up');
    foreach (['', '/bookings', '/bookings?status=new&q=kochi', '/enquiries', '/packages', '/packages/new', '/packages/1', '/destinations/1', '/cabs', '/cabs/1', '/reviews', '/content', '/account', "/bookings/{$cab['id']}"] as $p) {
        ok(http("/admin$p")[0] === 200, "admin $p");
    }
    ok(!str_contains(http("/admin/bookings/{$cab['id']}")[1], '<b>Traveller</b>'), 'traveller input is escaped');
    http("/admin/bookings/{$cab['id']}", ['_csrf' => token('/admin'), 'status' => 'confirmed', 'note' => 'Driver booked']);
    $p = http("/admin/bookings/{$cab['id']}")[1];
    ok(str_contains($p, 'New to Confirmed') && str_contains($p, 'Driver booked'), 'status and note are saved');
    ok(str_contains(http('/admin/bookings.csv')[1], $cab['ref']), 'CSV export');

    $png = "$db.png";
    imagepng(imagecreatetruecolor(1200, 900), $png);
    $r = http('/admin/packages/new', ['_csrf' => token('/admin'), 'title' => 'Smoke test trip', 'type' => 'tour', 'nights' => 2, 'days' => 3, 'price' => '1,24,500', 'summary' => 'Test', 'places[0]' => 'munnar', 'published' => 1, 'itinerary' => 'One | Two', 'up_image' => new CURLFile($png, 'image/png', 'x.png')]);
    $row = $pdo->query("SELECT * FROM packages WHERE slug='smoke-test-trip'")->fetch();
    ok($row && $row['price'] == 124500 && is_file("$root/public/{$row['image']}"), 'package with a photo is saved');
    ok(str_contains(http('/packages/smoke-test-trip')[1], '₹1,24,500'), 'new package is live with its price');
    file_put_contents("$db.php", '<?php echo 1;');
    ok(http("/admin/packages/{$row['id']}", ['_csrf' => token('/admin'), 'title' => 'Smoke test trip', 'summary' => 'x', 'up_image' => new CURLFile("$db.php", 'image/png', 'x.png')])[0] === 422, 'a script posing as a photo is refused');
    http("/admin/packages/{$row['id']}/toggle", ['_csrf' => token('/admin')]);
    ok(http('/packages/smoke-test-trip')[0] === 404, 'hidden package is off the site');
    foreach (glob("$root/public/" . substr($row['image'], 0, -5) . '*') as $f) unlink($f);

    $set = ['phone' => '+91 90000 00009', 'whatsapp' => '+91 90000 00009', 'email' => 'hello@example.com', 'hero_title' => 'Changed headline'];
    http('/admin/content', ['_csrf' => token('/admin')] + $set);
    $home = http('/')[1];
    ok(str_contains($home, 'Changed headline') && str_contains($home, 'wa.me/919000000009') && str_contains($home, 'tel:+919000000009'), 'content and contacts update the site');
    http('/admin/logout', ['_csrf' => token('/admin')]);
    ok(str_contains(http('/admin/bookings')[2], '/admin/login'), 'signing out closes the admin');
    for ($i = 0; $i < 9; $i++) $r = http('/admin/login', ['_csrf' => token('/admin/login'), 'email' => 'test@example.com', 'pass' => 'wrong']);
    ok(str_contains($r[1], 'Too many tries'), 'password guessing is slowed');
    ok(!preg_match('/(Warning|Notice|Deprecated|Fatal)/', (string) file_get_contents("$db.log")), 'no PHP warnings');
} finally {
    proc_terminate($server);
    if ($fail) echo file_get_contents("$db.log");
    array_map('unlink', array_filter(glob("$db*") ?: [], 'is_file'));
    @unlink($jar);
}
echo $fail ? "\n$fail failed\n" : "\nAll passed\n";
exit($fail ? 1 : 0);
