<?php
$days = pairs($p['itinerary']);
$gallery = lines($p['gallery']);
$isTour = $p['type'] === 'tour';
$back = ['tour' => ['packages', 'Packages'], 'ayurveda' => ['ayurveda', 'Ayurveda'], 'group' => ['group-tours', 'Group tours']][$p['type']] ?? ['packages', 'Packages'];
$ld = array_filter(['@context' => 'https://schema.org', '@type' => 'TouristTrip', 'name' => $p['title'], 'description' => $p['summary'], 'itinerary' => ['@type' => 'ItemList', 'itemListElement' => array_map(fn($d, $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $d[0]], $days, array_keys($days))],
    'offers' => $p['price'] ? ['@type' => 'Offer', 'price' => (int) $p['price'], 'priceCurrency' => 'INR'] : null]);
?>
<script type="application/ld+json"><?= json_encode($ld, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
<section class="pk-hero"><div class="pk-img" style="view-transition-name:pk-<?= e($p['slug']) ?>"><?= img($p['image'], '', 'loading="eager" fetchpriority="high"', '(max-width: 900px) 100vw, 60vw') ?></div>
  <div class="pk-title"><p class="crumb"><a href="<?= url($back[0]) ?>"><?= $back[1] ?></a></p><h1><?= e($p['title']) ?></h1><p><?= e($p['summary']) ?></p><p class="pk-len"><b><?= (int) $p['days'] ?></b> days<?php if ($p['nights']): ?><b><?= (int) $p['nights'] ?></b> nights<?php endif ?><?php if (count($places) > 1): ?><b><?= count($places) ?></b> places<?php endif ?></p></div>
</section>
<div class="wrap pk-grid">
  <div>
    <?php if (lines($p['highlights'])): ?><section><h2>What you will do</h2><ul class="ticks big"><?php foreach (lines($p['highlights']) as $h): ?><li><?= icon('check') ?><?= e($h) ?></li><?php endforeach ?></ul></section><?php endif ?>
    <?php if ($days): ?><section><h2><?= $p['type'] === 'ayurveda' ? 'How the stay runs' : 'Day by day' ?></h2><ol class="days"><?php foreach ($days as $i => [$t, $x]): ?><li><?php if ($p['type'] !== 'ayurveda'): ?><span class="day">Day <?= $i + 1 ?></span><?php endif ?><h3><?= e($t) ?></h3><p><?= e($x) ?></p></li><?php endforeach ?></ol></section><?php endif ?>
    <?php if (count($places) > 1): ?><section><h2>Where you stop</h2><div class="stop-row"><?php foreach ($places as $d): ?><a href="<?= url('destinations/' . $d['slug']) ?>"><?= img($d['image'], '', '', '200px') ?><b><?= e($d['name']) ?></b></a><?php endforeach ?></div></section><?php endif ?>
    <section class="inout"><?php if (lines($p['inclusions'])): ?><div><h2>Included</h2><ul class="ticks"><?php foreach (lines($p['inclusions']) as $h): ?><li><?= icon('check') ?><?= e($h) ?></li><?php endforeach ?></ul></div><?php endif ?><?php if (lines($p['exclusions'])): ?><div><h2>Not included</h2><ul class="ticks no"><?php foreach (lines($p['exclusions']) as $h): ?><li><?= icon('x') ?><?= e($h) ?></li><?php endforeach ?></ul></div><?php endif ?></section>
    <?php if ($gallery): ?><section><h2>Photos</h2><?php partial('_gallery', ['gallery' => $gallery, 'alt' => $p['title']]) ?></section><?php endif ?>
  </div>
  <aside class="ask">
    <p class="ask-price"><?php if ($p['price']): ?><b><?= money($p['price']) ?></b><span><?= e($p['price_note'] ?: 'per person') ?></span><?php else: ?><b>Price on request</b><span>It depends on your dates, hotel choice and group. We tell you on the call.</span><?php endif ?></p>
    <dl><div><dt><?= icon('clock') ?>Length</dt><dd><?= e(duration($p)) ?></dd></div><?php if ($p['group_size']): ?><div><dt><?= icon('users') ?>Group</dt><dd><?= e($p['group_size']) ?></dd></div><?php endif ?><?php if ($p['schedule']): ?><div><dt><?= icon('calendar') ?>Dates</dt><dd><?= e($p['schedule']) ?></dd></div><?php endif ?><?php if ($places): ?><div><dt><?= icon('pin') ?>Places</dt><dd><?= implode(', ', array_map(fn($d) => '<a href="' . url('destinations/' . $d['slug']) . '">' . e($d['name']) . '</a>', $places)) ?></dd></div><?php endif ?></dl>
    <a class="btn wide" href="<?= url('book?package=' . $p['slug']) ?>">Book now</a>
    <a class="btn wide light" href="<?= e(whatsapp('Hello Kalpak Holidays, I am interested in "' . $p['title'] . '" (' . duration($p) . ').')) ?>"><?= icon('chat') ?>Ask on WhatsApp</a>
    <div class="ask-tools"><button type="button" data-save="<?= e($p['slug']) ?>" aria-pressed="false"><?= icon('heart') ?><span>Save</span></button><button type="button" data-share><?= icon('share') ?><span>Share</span></button></div>
  </aside>
</div>
<div class="buybar"><span><b><?= $p['price'] ? money($p['price']) : 'Price on request' ?></b><small><?= e(duration($p)) ?></small></span><a class="btn" href="<?= url('book?package=' . $p['slug']) ?>">Book now</a></div>
<?php if ($more): ?><section class="band wash"><div class="wrap"><h2>You may also like</h2><div class="cards swipe"><?php foreach ($more as $m) partial('_card', ['p' => $m]) ?></div></div></section><?php endif ?>
