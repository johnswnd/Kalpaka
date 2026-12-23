<?php
declare(strict_types=1);

/** Field types: text, area, list (one per line), pairs ("Title | text" per line), int, select, bool, image, gallery, places, slug. */
function admin_types(): array
{
    $common = [
        'slug' => ['slug', 'Web address', 'Leave empty to make one from the name. Changing it breaks old links.'],
        'image' => ['image', 'Main photo'],
        'gallery' => ['gallery', 'More photos'],
        'featured' => ['bool', 'Show on the home page'],
        'published' => ['bool', 'Visible on the website'],
        'sort' => ['int', 'Order', 'Lower numbers come first.'],
    ];
    $pick = fn(array $k) => array_intersect_key($common, array_flip($k));
    return [
        'packages' => ['one' => 'package', 'many' => 'Packages', 'name' => 'title', 'public' => 'packages/', 'fields' => [
            'title' => ['text', 'Name', 'req' => true], 'type' => ['select', 'Kind', 'options' => ['tour' => 'Tour package', 'ayurveda' => 'Ayurveda', 'group' => 'Group tour']], 'theme' => ['text', 'Theme', 'Used as a filter, such as Hills, Beach or Honeymoon.'],
            'nights' => ['int', 'Nights'], 'days' => ['int', 'Days'], 'price' => ['int', 'Price in rupees', 'Leave empty to show "Price on request".'], 'price_note' => ['text', 'Price is', 'For example: per person, twin sharing'],
            'summary' => ['area', 'Short description', 'req' => true], 'places' => ['places', 'Places on the route'], 'highlights' => ['list', 'What travellers will do'], 'itinerary' => ['pairs', 'Day by day', 'One day per line: Title | What happens'],
            'inclusions' => ['list', 'Included'], 'exclusions' => ['list', 'Not included'], 'group_size' => ['text', 'Group size', 'Group tours only.'], 'schedule' => ['text', 'Dates or schedule', 'Group tours only.'],
        ] + $common],
        'destinations' => ['one' => 'destination', 'many' => 'Destinations', 'name' => 'name', 'public' => 'destinations/', 'fields' => [
            'name' => ['text', 'Name', 'req' => true], 'name_ml' => ['text', 'Name in Malayalam'], 'category' => ['select', 'Kind of place', 'options' => CATEGORIES], 'tagline' => ['text', 'Short line'], 'best_time' => ['text', 'Best time to visit'],
            'description' => ['area', 'Description'], 'attractions' => ['list', 'What to see'], 'highlights' => ['list', 'Worth doing'], 'lat' => ['text', 'Latitude'], 'lng' => ['text', 'Longitude'],
        ] + $pick(['slug', 'image', 'gallery', 'published', 'sort'])],
        'cabs' => ['table' => 'vehicles', 'one' => 'vehicle', 'many' => 'Cabs', 'name' => 'name', 'public' => null, 'fields' => [
            'name' => ['text', 'Name', 'req' => true], 'examples' => ['text', 'Models'], 'seats' => ['int', 'Seats for passengers'], 'bags' => ['int', 'Bags'], 'best_for' => ['text', 'Best for'], 'rate_km' => ['int', 'Rate per km in rupees', 'Leave empty to show "Fare on request". With a rate, the booking form shows a rough fare.'], 'features' => ['list', 'Features'],
        ] + $pick(['slug', 'image', 'published', 'sort'])],
        'reviews' => ['table' => 'testimonials', 'one' => 'review', 'many' => 'Reviews', 'name' => 'name', 'public' => null, 'fields' => [
            'name' => ['text', 'Traveller', 'req' => true], 'place' => ['text', 'From'], 'body' => ['area', 'What they said', 'Only real reviews, with their permission.', 'req' => true], 'rating' => ['int', 'Stars, 1 to 5'],
        ] + $pick(['published', 'sort'])],
    ];
}

const SETTINGS = [
    'Contact details' => ['phone' => ['text', 'Phone', 'With country code, such as +91 98765 43210'], 'whatsapp' => ['text', 'WhatsApp number', 'With country code'], 'email' => ['text', 'Public email'], 'alert_email' => ['text', 'Send booking alerts to', 'One or more emails, separated by commas. Empty means the public email.'], 'address' => ['area', 'Office address'], 'map_query' => ['text', 'Google Maps search', 'What to search for on the map. Empty means the address.'], 'hours' => ['text', 'Office hours']],
    'Social links' => ['instagram' => ['text', 'Instagram link'], 'facebook' => ['text', 'Facebook link'], 'youtube' => ['text', 'YouTube link']],
    'Home page' => ['hero_title' => ['text', 'Headline'], 'hero_text' => ['area', 'Text under the headline']],
    'About page' => ['about_story' => ['area', 'Our story'], 'about_philosophy' => ['area', 'Travel philosophy'], 'about_mission' => ['area', 'Mission'], 'about_vision' => ['area', 'Vision'], 'about_promise' => ['list', 'Promise', 'One per line.']],
];

function admin_dispatch(string $method, string $path): void
{
    start_session();
    header('Cache-Control: no-store');
    header('X-Robots-Tag: noindex');
    $has = (bool) val('SELECT COUNT(*) FROM admins');
    $me = isset($_SESSION['admin']) ? row('SELECT id, name, email FROM admins WHERE id=?', [$_SESSION['admin']]) : null;
    $post = $method === 'POST';
    if ($post && !csrf_ok()) {
        flash('The page was open for too long. Please try again.');
        redirect($me ? 'admin' : 'admin/login');
    }
    if (!$has) {
        $path === 'setup' ? admin_setup($post) : redirect('admin/setup');
        return;
    }
    if (!$me) {
        $path === 'login' ? admin_login($post) : redirect('admin/login');
        return;
    }
    $GLOBALS['me'] = $me;
    $part = explode('/', $path);
    $types = admin_types();
    if ($path === '') {
        admin_home();
    } elseif ($path === 'logout' && $post) {
        $_SESSION = [];
        session_regenerate_id(true);
        redirect('admin/login');
    } elseif ($path === 'bookings.csv') {
        admin_csv();
    } elseif (in_array($part[0], ['bookings', 'enquiries'], true)) {
        isset($part[1]) ? admin_booking((int) $part[1], $post) : admin_bookings($part[0]);
    } elseif ($path === 'content') {
        admin_content($post);
    } elseif ($path === 'account') {
        admin_account($post, $me);
    } elseif (isset($types[$part[0]])) {
        $t = $types[$part[0]] + ['key' => $part[0], 'table' => $part[0]];
        isset($part[1]) ? admin_edit($t, $part[1] === 'new' ? 0 : (int) $part[1], $post, $part[2] ?? '') : render('admin/list', ['t' => $t, 'items' => rows("SELECT * FROM {$t['table']} ORDER BY sort, id"), 'title' => $t['many']]);
    } else {
        render('admin/missing', ['title' => 'Not found'], 404);
    }
}

function admin_setup(bool $post): void
{
    // Only someone who can read files on the server can create the first login.
    $file = dirname(__DIR__) . '/storage/setup-key.txt';
    if (!is_file($file)) {
        file_put_contents($file, bin2hex(random_bytes(8)) . "\n");
        chmod($file, 0600);
    }
    $error = null;
    if ($post) {
        [$name, $email, $pass] = [trim((string) ($_POST['name'] ?? '')), strtolower(trim((string) ($_POST['email'] ?? ''))), (string) ($_POST['pass'] ?? '')];
        if (limited('setup', 10, 30)) {
            $error = 'Too many tries. Wait half an hour.';
        } elseif (!hash_equals(trim(file_get_contents($file)), trim((string) ($_POST['key'] ?? '')))) {
            $error = 'The setup key is not right.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 10) {
            $error = 'Enter a valid email and a password of at least 10 characters.';
        } else {
            $id = insert('admins', ['name' => $name ?: 'Admin', 'email' => $email, 'pass' => password_hash($pass, PASSWORD_DEFAULT), 'created_at' => now()]);
            unlink($file);
            session_regenerate_id(true);
            $_SESSION['admin'] = $id;
            redirect('admin');
        }
    }
    render('admin/login', ['setup' => true, 'error' => $error, 'title' => 'Create your login']);
}

function admin_login(bool $post): void
{
    $error = null;
    if ($post) {
        $a = row('SELECT * FROM admins WHERE email=?', [strtolower(trim((string) ($_POST['email'] ?? '')))]);
        if (limited('login', 8, 15)) {
            $error = 'Too many tries. Wait 15 minutes.';
        } elseif (password_verify((string) ($_POST['pass'] ?? ''), $a['pass'] ?? '$2y$12$vq5oDeEvq0npMu2zcuQPJO0QYpdtsCNpUlFgoWEPW2jb7c0WajNXG') && $a) {
            session_regenerate_id(true);
            $_SESSION['admin'] = $a['id'];
            redirect('admin');
        } else {
            $error = 'The email or password is not right.';
        }
    }
    render('admin/login', ['setup' => false, 'error' => $error, 'title' => 'Sign in']);
}

function admin_home(): void
{
    $in = "kind <> 'contact'";
    $todo = [];
    foreach (['phone' => 'Add the phone number', 'whatsapp' => 'Add the WhatsApp number', 'email' => 'Add the email for booking alerts', 'address' => 'Add the office address'] as $k => $t) {
        if (!setting($k) && !($k === 'email' && setting('alert_email'))) {
            $todo[] = [$t, 'content'];
        }
    }
    if ($n = val('SELECT COUNT(*) FROM packages WHERE published=1 AND price IS NULL')) {
        $todo[] = ["Check the draft packages and add prices ($n without a price)", 'packages'];
    }
    if ($n = val('SELECT COUNT(*) FROM vehicles WHERE published=1 AND rate_km IS NULL')) {
        $todo[] = ["Check the vehicle list and add rates ($n without a rate)", 'cabs'];
    }
    render('admin/home', [
        'title' => 'Dashboard', 'todo' => $todo,
        'stats' => ['All bookings' => [val("SELECT COUNT(*) FROM bookings WHERE $in"), ''], 'New' => [val("SELECT COUNT(*) FROM bookings WHERE $in AND status='new'"), 'new'],
            'In progress' => [val("SELECT COUNT(*) FROM bookings WHERE $in AND status IN ('contacted','discussion')"), 'open'], 'Confirmed' => [val("SELECT COUNT(*) FROM bookings WHERE $in AND status='confirmed'"), 'confirmed']],
        'recent' => rows('SELECT * FROM bookings ORDER BY id DESC LIMIT 8'),
        'soon' => rows("SELECT * FROM bookings WHERE status='confirmed' AND travel_date >= ? ORDER BY travel_date LIMIT 6", [date('Y-m-d')]),
    ]);
}

function booking_filter(string $section): array
{
    $g = fn($k) => is_string($_GET[$k] ?? null) ? trim($_GET[$k]) : '';
    $w = [$section === 'enquiries' ? "kind IN ('contact','custom')" : "kind <> 'contact'"];
    $a = [];
    if ($g('status') === 'open') {
        $w[] = "status IN ('contacted','discussion')";
    } elseif (isset(STATUSES[$g('status')])) {
        $w[] = 'status=?';
        $a[] = $g('status');
    }
    if (isset(KINDS[$g('kind')])) {
        $w[] = 'kind=?';
        $a[] = $g('kind');
    }
    if ($g('q') !== '') {
        $w[] = '(name LIKE ? OR phone LIKE ? OR email LIKE ? OR ref LIKE ? OR subject LIKE ?)';
        array_push($a, ...array_fill(0, 5, '%' . $g('q') . '%'));
    }
    return [implode(' AND ', $w), $a];
}

function admin_bookings(string $section): void
{
    [$w, $a] = booking_filter($section);
    $page = max(1, (int) ($_GET['page'] ?? 1));
    $total = (int) val("SELECT COUNT(*) FROM bookings WHERE $w", $a);
    $off = ($page - 1) * 30;
    render('admin/bookings', ['section' => $section, 'title' => $section === 'enquiries' ? 'Enquiries' : 'Bookings', 'items' => rows("SELECT * FROM bookings WHERE $w ORDER BY id DESC LIMIT 30 OFFSET $off", $a), 'total' => $total, 'page' => $page, 'pages' => max(1, (int) ceil($total / 30))]);
}

function admin_booking(int $id, bool $post): void
{
    $b = row('SELECT * FROM bookings WHERE id=?', [$id]);
    if (!$b) {
        render('admin/missing', ['title' => 'Not found'], 404);
        return;
    }
    if ($post) {
        $note = trim((string) ($_POST['note'] ?? ''));
        $status = (string) ($_POST['status'] ?? '');
        if (isset(STATUSES[$status]) && $status !== $b['status']) {
            update('bookings', $id, ['status' => $status, 'updated_at' => now()]);
            insert('notes', ['booking_id' => $id, 'author' => $GLOBALS['me']['name'], 'body' => 'Status: ' . STATUSES[$b['status']] . ' to ' . STATUSES[$status], 'created_at' => now()]);
        }
        if ($note !== '') {
            insert('notes', ['booking_id' => $id, 'author' => $GLOBALS['me']['name'], 'body' => mb_substr($note, 0, 3000), 'created_at' => now()]);
        }
        flash('Saved.');
        redirect("admin/bookings/$id");
    }
    render('admin/booking', ['b' => $b, 'notes' => rows('SELECT * FROM notes WHERE booking_id=? ORDER BY id DESC', [$id]), 'title' => $b['ref']]);
}

function admin_csv(): void
{
    [$w, $a] = booking_filter(($_GET['section'] ?? '') === 'enquiries' ? 'enquiries' : 'bookings');
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="kalpak-bookings-' . date('Y-m-d') . '.csv"');
    $f = fopen('php://output', 'w');
    fwrite($f, "\xEF\xBB\xBF");
    $put = function (array $r) use ($f) {
        // A leading =, +, - or @ would run as a formula in Excel.
        fputcsv($f, array_map(fn($v) => preg_match('/^[=+\-@\t]/', (string) $v) ? "'" . $v : (string) $v, $r), ',', '"', '');
    };
    $put(['Reference', 'Received', 'Kind', 'Status', 'Name', 'Phone', 'Email', 'Request', 'Travel date', 'People', 'Details']);
    foreach (rows("SELECT * FROM bookings WHERE $w ORDER BY id DESC", $a) as $b) {
        $d = json_decode($b['details'], true) ?: [];
        $put([$b['ref'], $b['created_at'], KINDS[$b['kind']], STATUSES[$b['status']], $b['name'], $b['phone'], $b['email'], $b['subject'], $b['travel_date'], $b['guests'], implode('; ', array_map(fn($k, $v) => "$k: $v", array_keys($d), $d))]);
    }
}

/** Saves an uploaded picture as WebP. Re-encoding also drops anything hidden in the file. */
function save_image(string $tmp): ?string
{
    $info = @getimagesize($tmp);
    if (!$info || !in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true) || $info[0] * $info[1] > 50_000_000) {
        return null;
    }
    $im = @imagecreatefromstring((string) file_get_contents($tmp));
    if (!$im) {
        return null;
    }
    if ($info[2] === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
        $turn = [3 => 180, 6 => -90, 8 => 90][@exif_read_data($tmp)['Orientation'] ?? 0] ?? 0;
        $im = $turn ? imagerotate($im, $turn, 0) : $im;
    }
    imagepalettetotruecolor($im);
    imagesavealpha($im, true);
    $name = 'uploads/' . date('Ymd') . '-' . bin2hex(random_bytes(6));
    foreach (['' => 1800, '-sm' => 800] as $end => $max) {
        $w = min($max, imagesx($im));
        $out = $w < imagesx($im) ? imagescale($im, $w, -1, IMG_BICUBIC) : $im;
        imagesavealpha($out, true);
        if (!imagewebp($out, PUBLIC_DIR . "/$name$end.webp", 82)) {
            return null;
        }
    }
    return "$name.webp";
}

function uploads(string $key): array
{
    $f = $_FILES[$key] ?? null;
    if (!$f) {
        return [[], []];
    }
    $ok = $bad = [];
    foreach ((array) $f['error'] as $i => $code) {
        if ($code === UPLOAD_ERR_NO_FILE) {
            continue;
        }
        $path = $code === UPLOAD_ERR_OK && is_uploaded_file(((array) $f['tmp_name'])[$i]) ? save_image(((array) $f['tmp_name'])[$i]) : null;
        $path ? $ok[] = $path : $bad[] = ((array) $f['name'])[$i];
    }
    return [$ok, $bad];
}

function admin_edit(array $t, int $id, bool $post, string $action): void
{
    $item = $id ? row("SELECT * FROM {$t['table']} WHERE id=?", [$id]) : ['published' => 1, 'sort' => (int) val("SELECT COALESCE(MAX(sort),0)+1 FROM {$t['table']}")];
    if (!$item) {
        render('admin/missing', ['title' => 'Not found'], 404);
        return;
    }
    $errors = [];
    if ($post && $id && $action === 'delete') {
        q("DELETE FROM {$t['table']} WHERE id=?", [$id]);
        flash('Deleted ' . $item[$t['name']] . '.');
        redirect("admin/{$t['key']}");
    }
    if ($post && $id && $action === 'toggle') {
        update($t['table'], $id, ['published' => $item['published'] ? 0 : 1]);
        redirect("admin/{$t['key']}");
    }
    if ($post) {
        $new = [];
        foreach ($t['fields'] as $k => $f) {
            $v = $_POST[$k] ?? '';
            $s = is_string($v) ? trim(str_replace("\r", '', $v)) : '';
            switch ($f[0]) {
                case 'bool': $new[$k] = $v ? 1 : 0; break;
                case 'int': $new[$k] = $s === '' ? (in_array($k, ['price', 'rate_km'], true) ? null : 0) : max(0, min(99999999, (int) preg_replace('/[^\d]/', '', $s))); break;
                case 'select': $new[$k] = isset($f['options'][$s]) ? $s : array_key_first($f['options']); break;
                case 'places':
                    // Keep the order the admin ticked them in, which is the order of the route.
                    $order = array_filter(explode(',', (string) ($_POST['places_order'] ?? '')));
                    $on = array_filter((array) $v, 'is_string');
                    $new[$k] = implode(',', array_unique([...array_intersect($order, $on), ...$on]));
                    break;
                case 'image':
                    [$ok, $bad] = uploads('up_image');
                    $new[$k] = $ok[0] ?? (string) ($item[$k] ?? '');
                    if ($bad) $errors[$k] = 'That photo could not be saved. Use a JPG, PNG or WebP under ' . ini_get('upload_max_filesize') . '.';
                    break;
                case 'gallery':
                    [$ok, $bad] = uploads('up_gallery');
                    $new[$k] = implode("\n", [...array_intersect(lines($item[$k] ?? ''), (array) ($_POST['keep'] ?? [])), ...$ok]);
                    if ($bad) $errors[$k] = 'These photos could not be saved: ' . implode(', ', $bad);
                    break;
                case 'slug': $new[$k] = $s; break;
                default: $new[$k] = mb_substr($s, 0, in_array($f[0], ['area', 'list', 'pairs'], true) ? 10000 : 190);
            }
            if (!empty($f['req']) && ($new[$k] ?? '') === '') {
                $errors[$k] = 'This cannot be empty.';
            }
        }
        if (isset($t['fields']['slug'])) {
            $base = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($new['slug'] ?: $new[$t['name']])), '-') ?: $t['one'] . '-' . time();
            $new['slug'] = $base = substr($base, 0, 140);
            for ($n = 2; val("SELECT 1 FROM {$t['table']} WHERE slug=? AND id<>?", [$new['slug'], $id]); $n++) {
                $new['slug'] = "$base-$n";
            }
        }
        if (!$errors) {
            $id ? update($t['table'], $id, $new) : insert($t['table'], $new);
            flash('Saved ' . $new[$t['name']] . '.');
            redirect("admin/{$t['key']}");
        }
        $item = $new + $item;
    }
    render('admin/edit', ['t' => $t, 'id' => $id, 'item' => $item, 'errors' => $errors, 'title' => $id ? 'Edit ' . $item[$t['name']] : "New {$t['one']}"], $errors ? 422 : 200);
}

function admin_content(bool $post): void
{
    $errors = [];
    if ($post) {
        foreach (SETTINGS as $fields) {
            foreach ($fields as $k => $f) {
                $v = trim(str_replace("\r", '', is_string($_POST[$k] ?? null) ? $_POST[$k] : ''));
                if (in_array($k, ['instagram', 'facebook', 'youtube'], true) && $v !== '' && !preg_match('#^https://#', $v)) {
                    $errors[$k] = 'Start the link with https://';
                    continue;
                }
                if (in_array($k, ['email', 'alert_email'], true) && $v !== '') {
                    foreach (preg_split('/[\s,;]+/', $v) as $one) {
                        if (!filter_var($one, FILTER_VALIDATE_EMAIL)) $errors[$k] = "Check this email: $one";
                    }
                    if (isset($errors[$k])) continue;
                }
                set_setting($k, mb_substr($v, 0, 5000));
            }
        }
        if (!$errors) {
            flash('Saved. The website shows the changes now.');
            redirect('admin/content');
        }
        setting('__reload');
    }
    render('admin/content', ['errors' => $errors, 'title' => 'Content and contacts']);
}

function admin_account(bool $post, array $me): void
{
    $error = null;
    if ($post && ($_POST['do'] ?? '') === 'pass') {
        $a = row('SELECT * FROM admins WHERE id=?', [$me['id']]);
        if (!password_verify((string) ($_POST['old'] ?? ''), $a['pass'])) {
            $error = 'Your current password is not right.';
        } elseif (strlen((string) ($_POST['pass'] ?? '')) < 10) {
            $error = 'Use at least 10 characters.';
        } else {
            update('admins', (int) $me['id'], ['pass' => password_hash($_POST['pass'], PASSWORD_DEFAULT)]);
            flash('Password changed.');
            redirect('admin/account');
        }
    } elseif ($post && ($_POST['do'] ?? '') === 'add') {
        $email = strtolower(trim((string) ($_POST['email'] ?? '')));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen((string) ($_POST['pass'] ?? '')) < 10) {
            $error = 'Enter a valid email and a password of at least 10 characters.';
        } elseif (val('SELECT 1 FROM admins WHERE email=?', [$email])) {
            $error = 'That email already has a login.';
        } else {
            insert('admins', ['name' => trim((string) ($_POST['name'] ?? '')) ?: 'Staff', 'email' => $email, 'pass' => password_hash($_POST['pass'], PASSWORD_DEFAULT), 'created_at' => now()]);
            flash('Login created.');
            redirect('admin/account');
        }
    } elseif ($post && ($_POST['do'] ?? '') === 'remove' && (int) ($_POST['id'] ?? 0) !== (int) $me['id']) {
        q('DELETE FROM admins WHERE id=?', [(int) $_POST['id']]);
        flash('Login removed.');
        redirect('admin/account');
    }
    render('admin/account', ['error' => $error, 'admins' => rows('SELECT id, name, email FROM admins ORDER BY id'), 'me' => $me, 'title' => 'Logins']);
}
