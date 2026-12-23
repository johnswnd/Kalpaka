<?php
declare(strict_types=1);

function dispatch(string $method, string $path): void
{
    if ($path === '/admin' || str_starts_with($path, '/admin/')) {
        require_once __DIR__ . '/admin.php';
        admin_dispatch($method, trim(substr($path, 6), '/'));
        return;
    }
    if ($method === 'POST') {
        match ($path) {
            '/book' => page_book_post(),
            '/track' => page_track(),
            default => not_found(),
        };
        return;
    }
    if (preg_match('#^/(packages|destinations)/([a-z0-9-]+)$#', $path, $m)) {
        $m[1] === 'packages' ? page_package($m[2]) : page_destination($m[2]);
        return;
    }
    match ($path) {
        '/' => render('home', ['packages' => packages('featured=1', 'tour', 4), 'destinations' => destinations(), 'vehicles' => vehicles(), 'stays' => packages('1=1', 'ayurveda', 3), 'groups' => packages('1=1', 'group', 3), 'reviews' => rows('SELECT * FROM testimonials WHERE published=1 ORDER BY sort, id LIMIT 6'), 'title' => 'Kalpak Holidays | Kerala tour packages and cabs', 'home' => true,
            'desc' => 'Book Kerala tour packages, cabs, Ayurveda stays and group tours with Kalpak Holidays. Send a request online and our team calls you to confirm.']),
        '/packages' => render('packages', ['packages' => packages('1=1', 'tour'), 'destinations' => destinations(), 'title' => 'Kerala tour packages', 'desc' => 'Kerala tour packages for Munnar, Alleppey, Thekkady, Wayanad, Varkala and Kovalam, with stays, a private cab and a day-by-day plan.']),
        '/destinations' => render('destinations', ['destinations' => destinations(), 'title' => 'Places to visit in Kerala', 'desc' => 'Hill stations, backwaters, beaches, wildlife and culture: the best places to visit in Kerala and when to go.']),
        '/cabs' => render('cabs', ['vehicles' => vehicles(), 'title' => 'Tourist cabs in Kerala', 'desc' => 'Book a cab with a driver in Kerala: airport pickup and drop, one way and round trips, and local sightseeing by the day.']),
        '/ayurveda' => render('ayurveda', ['over' => true, 'packages' => packages('1=1', 'ayurveda'), 'title' => 'Ayurveda and wellness stays in Kerala', 'desc' => 'Ayurveda stays in Kerala, from a three-day break to a fourteen-day stay, with doctor consultation, treatment and food.']),
        '/group-tours' => render('groups', ['packages' => packages('1=1', 'group'), 'title' => 'Group tours in Kerala', 'desc' => 'Kerala group tours for families, colleges and companies, with one vehicle, rooms together and a coordinator.']),
        '/about' => render('about', ['title' => 'About Kalpak Holidays', 'desc' => 'Who we are and how Kalpak Holidays plans trips and cabs across Kerala.']),
        '/contact' => page_form('contact', 'contact', [], [], ['title' => 'Contact Kalpak Holidays', 'desc' => 'Call, WhatsApp or write to Kalpak Holidays about a Kerala trip or cab.']),
        '/book' => page_book(),
        '/thanks' => page_thanks(),
        '/track' => page_track(),
        '/privacy' => render('privacy', ['title' => 'Privacy', 'desc' => 'What Kalpak Holidays does with the details you send.']),
        '/credits' => render('credits', ['title' => 'Photo credits', 'desc' => 'Who took the photos on the Kalpak Holidays website, and their licences.']),
        '/sitemap.xml' => sitemap(),
        '/robots.txt' => (function () { header('Content-Type: text/plain'); echo "User-agent: *\nDisallow: " . url('admin') . "\nDisallow: " . url('thanks') . "\nDisallow: " . url('track') . "\n\nSitemap: " . site_url('sitemap.xml') . "\n"; })(),
        default => not_found(),
    };
}

function packages(string $where, string $type, int $limit = 200): array
{
    return rows("SELECT * FROM packages WHERE published=1 AND type=? AND $where ORDER BY sort, id LIMIT $limit", [$type]);
}

function destinations(): array { return rows('SELECT * FROM destinations WHERE published=1 ORDER BY sort, id'); }
function vehicles(): array { return rows('SELECT * FROM vehicles WHERE published=1 ORDER BY sort, id'); }
function not_found(): void { render('404', ['title' => 'Page not found', 'desc' => '', 'noindex' => true], 404); }

function page_package(string $slug): void
{
    $p = row('SELECT * FROM packages WHERE slug=? AND published=1', [$slug]);
    if (!$p) {
        not_found();
        return;
    }
    $on = array_filter(explode(',', (string) $p['places']));
    $places = array_filter(destinations(), fn($d) => in_array($d['slug'], $on, true));
    usort($places, fn($a, $b) => array_search($a['slug'], $on) <=> array_search($b['slug'], $on));
    $more = array_slice(array_filter(packages('1=1', $p['type']), fn($x) => $x['id'] != $p['id']), 0, 3);
    render('package', ['p' => $p, 'places' => $places, 'more' => $more, 'title' => $p['title'] . ' | ' . duration($p), 'desc' => $p['summary'], 'share' => $p['image']]);
}

function page_destination(string $slug): void
{
    $d = row('SELECT * FROM destinations WHERE slug=? AND published=1', [$slug]);
    if (!$d) {
        not_found();
        return;
    }
    $related = array_filter(rows('SELECT * FROM packages WHERE published=1 ORDER BY sort, id'), fn($p) => in_array($slug, explode(',', (string) $p['places']), true));
    render('destination', ['over' => true, 'd' => $d, 'related' => array_slice($related, 0, 6), 'others' => array_filter(destinations(), fn($x) => $x['slug'] !== $slug), 'title' => $d['name'] . ', Kerala: what to see and when to go', 'desc' => $d['tagline'] . '. ' . mb_strimwidth(lines($d['description'])[0] ?? '', 0, 130, '...')]);
}

function page_form(string $view, string $kind, array $old, array $errors, array $extra = []): void
{
    header('Cache-Control: no-store');
    render($view, $extra + ['kind' => $kind, 'old' => $old, 'errors' => $errors, 'destinations' => destinations(), 'vehicles' => vehicles(),
        'options' => rows('SELECT slug, title, type, nights, days, price FROM packages WHERE published=1 ORDER BY sort, id')], $errors ? 422 : 200);
}

function page_book(): void
{
    $kind = is_string($_GET['kind'] ?? null) && isset(KINDS[$_GET['kind']]) && $_GET['kind'] !== 'contact' ? $_GET['kind'] : 'tour';
    if (is_string($_GET['package'] ?? null) && ($t = val('SELECT type FROM packages WHERE slug=?', [$_GET['package']]))) {
        $kind = $t;
    }
    page_form('book', $kind, array_filter($_GET, fn($v) => is_string($v) || is_array($v)), [], ['title' => 'Book a trip or a cab', 'desc' => 'Send a booking request for a Kerala tour, cab, Ayurveda stay or group trip.']);
}

function page_book_post(): void
{
    $kind = is_string($_POST['kind'] ?? null) ? $_POST['kind'] : '';
    $view = $kind === 'contact' ? 'contact' : 'book';
    [$b, $errors] = read_booking($_POST);
    if (!csrf_ok()) {
        $errors['form'] = 'The page was open for too long. Press send again.';
    }
    if (!$errors && ($_POST['website'] ?? '') !== '') {
        redirect('/'); // Hidden field filled in: a bot.
    }
    if (!$errors && limited('book', 8, 60)) {
        $errors['form'] = 'You have sent several requests in the last hour. Please call or WhatsApp us instead.';
    }
    if ($errors) {
        page_form($view, $b['kind'], $_POST, $errors, ['title' => 'Check your request', 'desc' => '', 'noindex' => true]);
        return;
    }
    $_SESSION['last'] = save_booking($b)['ref'];
    redirect('/thanks');
}

function page_thanks(): void
{
    start_session();
    $b = isset($_SESSION['last']) ? row('SELECT * FROM bookings WHERE ref=?', [$_SESSION['last']]) : null;
    if (!$b) {
        redirect('/');
    }
    header('Cache-Control: no-store');
    render('thanks', ['b' => $b, 'title' => 'Request received', 'desc' => '', 'noindex' => true]);
}

function page_track(): void
{
    $b = $error = null;
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $ref = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', is_string($_POST['ref'] ?? null) ? $_POST['ref'] : ''));
        $ref = 'KH-' . preg_replace('/^KH/', '', $ref);
        $dig = digits(is_string($_POST['phone'] ?? null) ? $_POST['phone'] : '');
        if (!csrf_ok()) {
            $error = 'The page was open for too long. Try again.';
        } elseif (limited('track', 12, 30)) {
            $error = 'Too many tries. Wait half an hour, or call us.';
        } else {
            $b = row('SELECT * FROM bookings WHERE ref=?', [$ref]);
            // The last eight digits, so it matches with or without the country code.
            if (!$b || strlen($dig) < 8 || substr($dig, -8) !== substr((string) $b['phone_digits'], -8)) {
                $b = null;
                $error = 'No request matches that reference and phone number. Check both and try again.';
            }
        }
    }
    header('Cache-Control: no-store');
    render('track', ['b' => $b, 'error' => $error, 'title' => 'Check your request', 'desc' => 'See the status of your Kalpak Holidays booking request.', 'noindex' => true]);
}

function sitemap(): void
{
    header('Content-Type: application/xml; charset=UTF-8');
    $u = ['', 'packages', 'destinations', 'cabs', 'ayurveda', 'group-tours', 'about', 'contact', 'book', 'privacy', 'credits'];
    foreach (rows('SELECT slug FROM packages WHERE published=1') as $r) {
        $u[] = 'packages/' . $r['slug'];
    }
    foreach (destinations() as $r) {
        $u[] = 'destinations/' . $r['slug'];
    }
    echo '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
    foreach ($u as $x) {
        echo '<url><loc>' . e(site_url($x)) . '</loc></url>';
    }
    echo '</urlset>';
}
