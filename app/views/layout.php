<?php
$nav = ['packages' => 'Packages', 'cabs' => 'Cabs', 'destinations' => 'Destinations', 'ayurveda' => 'Ayurveda', 'group-tours' => 'Group tours', 'about' => 'About', 'contact' => 'Contact'];
$here = trim(substr((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), strlen(base_path())), '/');
$top = explode('/', $here)[0];
$full = str_contains($title, 'Kalpak') ? $title : "$title | Kalpak Holidays";
$shareImg = isset($share) && preg_match('/\.(webp|jpe?g|png)$/', $share) ? $share : 'assets/img/photos/share.jpg';
$org = array_filter(['@context' => 'https://schema.org', '@type' => 'TravelAgency', 'name' => 'Kalpak Holidays', 'url' => site_url(), 'logo' => site_url('assets/img/logo-dark-text.svg'), 'areaServed' => 'Kerala, India',
    'telephone' => setting('phone'), 'email' => setting('email'), 'address' => setting('address')]);
$hasWa = digits(setting('whatsapp')) !== '';
$social = array_filter(['Instagram' => setting('instagram'), 'Facebook' => setting('facebook'), 'YouTube' => setting('youtube')]);
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($full) ?></title>
<?php if ($desc): ?><meta name="description" content="<?= e($desc) ?>"><?php endif ?>
<?php if (!empty($noindex)): ?><meta name="robots" content="noindex"><?php else: ?><link rel="canonical" href="<?= e(site_url($here)) ?>"><?php endif ?>
<meta property="og:site_name" content="Kalpak Holidays"><meta property="og:type" content="website">
<meta property="og:title" content="<?= e($title) ?>"><meta property="og:description" content="<?= e($desc) ?>">
<meta property="og:image" content="<?= e(site_url($shareImg)) ?>"><meta name="twitter:card" content="summary_large_image">
<meta name="theme-color" content="#ffffff">
<link rel="icon" href="<?= url('favicon.svg') ?>" type="image/svg+xml">
<link rel="preload" href="<?= url('assets/fonts/anek-malayalam-latin-wdth-normal.woff2') ?>" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="<?= asset('site.css') ?>">
<script src="<?= asset('site.js') ?>" defer></script>
<script type="application/ld+json"><?= json_encode($org, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
</head>
<body<?= !empty($home) ? ' class="home over"' : (!empty($over) ? ' class="over"' : '') ?>>
<a class="skip" href="#main">Skip to content</a>
<header class="head" data-head>
  <div class="wrap">
    <a href="<?= url() ?>" class="brand" aria-label="Kalpak Holidays, home"><?php readfile(__DIR__ . '/_logo.svg') ?></a>
    <nav id="nav" aria-label="Main">
      <?php foreach ($nav as $k => $v): ?><a href="<?= url($k) ?>"<?= $top === $k ? ' aria-current="page"' : '' ?>><span><?= $v ?></span></a><?php endforeach ?>
      <a class="only-small" href="<?= url('book?kind=custom') ?>">Make a custom trip</a>
      <a class="only-small" href="<?= url('track') ?>">Check your request</a>
    </nav>
    <a class="btn small light own" href="<?= url('book?kind=custom') ?>">Make a custom trip</a>
    <a class="btn small" href="<?= url('book') ?>">Book now</a>
    <button class="burger" type="button" aria-expanded="false" aria-controls="nav" aria-label="Menu"><i></i><i></i></button>
  </div>
</header>
<main id="main"><?= $content ?></main>
<footer class="foot">
  <div class="wrap foot-grid">
    <div class="foot-brand"><?= str_replace(['id="g', 'url(#g'], ['id="f-g', 'url(#f-g'], file_get_contents(__DIR__ . '/_logo.svg')) ?>
      <p>Tour packages, cabs, Ayurveda and group tours across Kerala.</p>
      <?php if ($social): ?><p class="social"><?php foreach ($social as $n => $u): ?><a href="<?= e($u) ?>" rel="noopener"><?= $n ?></a><?php endforeach ?></p><?php endif ?>
    </div>
    <div><h2>Travel</h2><?php foreach (array_slice($nav, 0, 5) as $k => $v): ?><a href="<?= url($k) ?>"><?= $v ?></a><?php endforeach ?></div>
    <div><h2>Help</h2><a href="<?= url('book?kind=custom') ?>">Plan a custom trip</a><a href="<?= url('track') ?>">Check your request</a><a href="<?= url('about') ?>">About us</a><a href="<?= url('contact') ?>">Contact</a><a href="<?= url('privacy') ?>">Privacy</a><a href="<?= url('credits') ?>">Photo credits</a></div>
    <div><h2>Talk to us</h2>
      <?php if (setting('phone')): ?><a href="<?= phone_href() ?>"><?= e(setting('phone')) ?></a><?php endif ?>
      <?php if ($hasWa): ?><a href="<?= e(whatsapp('Hello Kalpak Holidays, I would like to plan a trip.')) ?>">WhatsApp</a><?php endif ?>
      <?php if (setting('email')): ?><a href="mailto:<?= e(setting('email')) ?>"><?= e(setting('email')) ?></a><?php endif ?>
      <?php if (setting('address')): ?><p><?= nl2br(e(setting('address'))) ?></p><?php endif ?>
      <a href="<?= url('contact') ?>">Send a message</a>
    </div>
  </div>
  <div class="wrap foot-end"><span>© <?= date('Y') ?> Kalpak Holidays</span><span>Website by <a href="https://cyberbix.in" rel="noopener">Cyberbix</a></span></div>
</footer>
<nav class="deal" aria-label="Contact and custom trip">
  <a class="deal-trip" href="<?= url('book?kind=custom') ?>"><?= icon('map') ?><span>Make a custom trip</span></a>
  <a class="deal-wa" href="<?= e(whatsapp('Hello Kalpak Holidays, I would like to plan a trip.')) ?>"><?= icon('chat') ?><span>WhatsApp</span></a>
</nav>
<nav class="dock" aria-label="Quick links">
  <a href="<?= url('packages') ?>"<?= $top === 'packages' ? ' aria-current="page"' : '' ?>><?= icon('map') ?>Packages</a>
  <a href="<?= url('cabs') ?>"<?= $top === 'cabs' ? ' aria-current="page"' : '' ?>><?= icon('car') ?>Cabs</a>
  <a href="<?= e(whatsapp('Hello Kalpak Holidays, I would like to plan a trip.')) ?>" class="wa"><?= icon('chat') ?>WhatsApp</a>
  <a href="<?= e(phone_href()) ?>"><?= icon('phone') ?>Call</a>
</nav>
</body>
</html>
