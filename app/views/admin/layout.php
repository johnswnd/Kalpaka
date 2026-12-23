<?php $me = $GLOBALS['me'] ?? null; $here = trim(substr((string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), strlen(base_path())), '/'); $sec = explode('/', $here)[1] ?? ''; $new = $me ? (int) val("SELECT COUNT(*) FROM bookings WHERE status='new' AND kind <> 'contact'") : 0; $msg = $me ? flash() : flash(); ?>
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= e($title) ?> | Kalpak admin</title><meta name="robots" content="noindex"><link rel="icon" href="<?= url('favicon.svg') ?>"><link rel="stylesheet" href="<?= asset('site.css') ?>"><link rel="stylesheet" href="<?= asset('admin.css') ?>"><script src="<?= asset('admin.js') ?>" defer></script></head>
<body class="adm<?= $me ? '' : ' out' ?>">
<?php if ($me): ?><aside class="side"><a class="brand" href="<?= url('admin') ?>" aria-label="Dashboard"><?php readfile(dirname(__DIR__) . '/_logo.svg') ?></a>
<nav aria-label="Admin"><?php foreach (['' => 'Dashboard', 'bookings' => 'Bookings', 'enquiries' => 'Enquiries', 'packages' => 'Packages', 'destinations' => 'Destinations', 'cabs' => 'Cabs', 'reviews' => 'Reviews', 'content' => 'Content', 'account' => 'Logins'] as $k => $v): ?><a href="<?= url(rtrim("admin/$k", '/')) ?>"<?= $sec === $k ? ' aria-current="page"' : '' ?>><?= $v ?><?php if ($k === 'bookings' && $new): ?><em><?= $new ?></em><?php endif ?></a><?php endforeach ?></nav>
<div class="side-end"><a href="<?= url() ?>">View website</a><form method="post" action="<?= url('admin/logout') ?>"><?= csrf_field() ?><button>Sign out</button></form></div></aside><?php endif ?>
<main><?php if ($msg): ?><p class="flash" role="status"><?= e($msg) ?></p><?php endif ?><?= $content ?></main>
</body></html>
