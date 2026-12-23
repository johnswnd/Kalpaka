<?php $gallery = [$d['image'], ...lines($d['gallery'])] ?>
<script type="application/ld+json"><?= json_encode(['@context' => 'https://schema.org', '@type' => 'TouristDestination', 'name' => $d['name'] . ', Kerala', 'description' => $d['tagline'], 'geo' => ['@type' => 'GeoCoordinates', 'latitude' => $d['lat'], 'longitude' => $d['lng']]], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
<section class="dest-hero" style="view-transition-name:ds-<?= e($d['slug']) ?>"><?= img($d['image'], $d['name'] . ': ' . $d['tagline'], 'loading="eager" fetchpriority="high"', '100vw') ?><div class="wrap">
  <p class="crumb"><a href="<?= url('destinations') ?>">Destinations</a></p><p class="ml" lang="ml"><?= e($d['name_ml']) ?></p><h1><?= e($d['name']) ?></h1><p class="lead"><?= e($d['tagline']) ?></p>
  <p class="btns"><a class="btn" href="<?= url('book?kind=custom&places[]=' . $d['slug']) ?>">Plan a trip here</a><a class="btn cabby" href="<?= url('book?kind=cab&drop=' . rawurlencode($d['name'])) ?>">Get a cab here</a></p>
</div></section>
<section class="band"><div class="wrap dest-grid">
  <div class="prose"><h2>About <?= e($d['name']) ?></h2><?php foreach (lines($d['description']) as $l): ?><p><?= e($l) ?></p><?php endforeach ?>
    <dl class="facts"><div><dt>Best time</dt><dd><?= e($d['best_time']) ?></dd></div><div><dt>Kind of place</dt><dd><?= e(CATEGORIES[$d['category']] ?? '') ?></dd></div></dl></div>
  <div><h2>What to see</h2><ul class="ticks"><?php foreach (lines($d['attractions']) as $l): ?><li><?= icon('pin') ?><?= e($l) ?></li><?php endforeach ?></ul></div>
  <div><h2>Worth doing</h2><ul class="ticks"><?php foreach (lines($d['highlights']) as $l): ?><li><?= icon('check') ?><?= e($l) ?></li><?php endforeach ?></ul></div>
</div>
<?php if (count($gallery) > 1) partial('_gallery', ['gallery' => $gallery, 'alt' => 'Photo of ' . $d['name']]) ?>
</section>
<?php if ($related): ?><section class="band wash"><div class="wrap"><h2>Trips that stop in <?= e($d['name']) ?></h2><div class="cards swipe"><?php foreach ($related as $p) partial('_card', ['p' => $p]) ?></div></div></section><?php endif ?>
<section class="band"><div class="wrap row-head"><h2>More places</h2></div><div class="rail" data-rail tabindex="0" aria-label="More destinations"><?php foreach ($others as $o) partial('_poster', ['d' => $o]) ?></div></section>
