<?php
$min = date('Y-m-d');
$by = array_column($destinations, null, 'slug');
// Height above the sea in metres, rounded. Shown as "about".
$fall = array_filter(['munnar' => 1600, 'vagamon' => 1100, 'thekkady' => 900, 'alleppey' => 0, 'varkala' => 0], fn($s) => isset($by[$s]), ARRAY_FILTER_USE_KEY);
?>
<section class="hero" data-hero data-on="tour">
  <div class="bg bg-tour"><?php foreach (['munnar', 'alleppey-2', 'kovalam'] as $i => $n): ?><?= img("assets/img/photos/$n.webp", '', $i ? 'loading="lazy"' : 'loading="eager" fetchpriority="high"', '100vw') ?><?php endforeach ?></div>
  <div class="bg bg-cab"><?= img('assets/img/photos/cab-munnar.webp', '', 'loading="eager"', '100vw') ?></div>
  <div class="wrap hero-in">
    <h1><?= e(setting('hero_title')) ?></h1>
    <div class="pick" role="tablist" aria-label="What do you need first?">
      <button type="button" role="tab" id="t-tour" aria-controls="p-tour" aria-selected="true"><i><?= icon('check') ?></i><span>Tour package</span></button>
      <button type="button" role="tab" id="t-cab" aria-controls="p-cab" aria-selected="false" tabindex="-1"><i><?= icon('check') ?></i><span>Cab with driver</span></button>
    </div>
    <div class="ask-bar">
      <form id="p-tour" role="tabpanel" aria-labelledby="t-tour" action="<?= url('packages') ?>" method="get">
        <label>Where to<select name="place"><option value="">Anywhere</option><?php foreach ($destinations as $d): ?><option value="<?= e($d['slug']) ?>"><?= e($d['name']) ?></option><?php endforeach ?></select></label>
        <label>How long<select name="nights"><option value="">Any length</option><option value="1-2">1 to 2 nights</option><option value="3-4">3 to 4 nights</option><option value="5-30">5 nights or more</option></select></label>
        <button class="btn">Find packages</button>
      </form>
      <form id="p-cab" role="tabpanel" aria-labelledby="t-cab" action="<?= url('book') ?>" method="get" data-quick hidden><input type="hidden" name="kind" value="cab">
        <label>Pickup<input name="pickup" list="places" placeholder="Kochi Airport" autocomplete="off"></label>
        <label>Drop<input name="drop" list="places" placeholder="Munnar" autocomplete="off"></label>
        <label class="when">Date<input type="date" name="date" min="<?= $min ?>"></label>
        <button class="btn">Get a cab</button>
      </form>
    </div>
    <p class="hero-more"><span data-est aria-live="polite"></span><a href="<?= url('ayurveda') ?>">Ayurveda stay</a><a href="<?= url('group-tours') ?>">Group tour</a><a href="<?= url('book?kind=custom') ?>">My own route</a></p>
  </div>
  <?php partial('_placelist') ?>
</section>

<section class="band trips-band">
  <div class="wrap">
    <div class="row-head"><h2>Trips people ask for</h2><a class="more" href="<?= url('packages') ?>">All packages<?= icon('arrow') ?></a></div>
    <div class="cards feature swipe"><?php foreach ($packages as $p) partial('_card', ['p' => $p]) ?></div>
  </div>
</section>

<?php if (count($fall) > 1): ?>
<section class="fall" data-fall style="--n:<?= count($fall) ?>" aria-label="From the hills to the sea">
  <div class="fall-pin">
    <?php foreach ($fall as $s => $m): $d = $by[$s] ?><a class="stage" href="<?= url('destinations/' . $s) ?>" data-alt="<?= $m ?>"><?= img($d['image'], '', '', '100vw') ?><span class="wrap"><b><?= e($d['name']) ?></b><em><?= e($d['tagline']) ?></em></span></a><?php endforeach ?>
    <div class="gauge" aria-hidden="true"><i></i><p><b data-alt-now><?= number_format(reset($fall)) ?></b> <span data-alt-unit>metres up</span></p></div>
    <h2 class="wrap">Down from the hills to the sea, in one trip</h2>
  </div>
</section>
<?php endif ?>

<section class="taxi">
  <div class="wrap cab-grid">
    <div>
      <h2>Tell us two places. We bring the cab.</h2>
      <?php partial('_route') ?>
      <div class="cabs-strip"><?php foreach ($vehicles as $v): ?><a href="<?= url('book?kind=cab&vehicle=' . $v['slug']) ?>"><?= img($v['image'], '', '', '200px') ?><b><?= e($v['name']) ?></b><small><?= (int) $v['seats'] ?> seats</small></a><?php endforeach ?></div>
    </div>
    <?php partial('_map') ?>
  </div>
</section>

<section class="band" data-year>
  <div class="wrap">
    <div class="row-head"><h2>When are you coming?</h2><p class="month-note" aria-live="polite"><span data-note>Each bar shows the months a place is at its best.</span> <a href="<?= url('ayurveda') ?>" data-rain hidden>See Ayurveda stays</a></p></div>
    <div class="year">
      <div class="year-grid">
        <div class="months" role="group" aria-label="Month of travel"><?php foreach (['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'] as $i => $m): ?><button type="button" data-m="<?= $i + 1 ?>" data-name="<?= $m ?>" aria-pressed="false" aria-label="<?= $m ?>"><?= $m[0] ?><s><?= substr($m, 1, 2) ?></s></button><?php endforeach ?></div>
        <?php foreach ($destinations as $d): $on = explode(',', months($d['best_time'])) ?><a class="yr" href="<?= url('destinations/' . $d['slug']) ?>" data-best="<?= months($d['best_time']) ?>" data-peek="<?= e(url(preg_replace('/\.webp$/', '-sm.webp', $d['image']))) ?>"><b><?= e($d['name']) ?></b><small><?= e($d['best_time']) ?></small><span aria-hidden="true"><?php for ($m = 1; $m < 13; $m++): ?><i<?= in_array((string) $m, $on, true) ? ' class="on"' : '' ?>></i><?php endfor ?></span></a><?php endforeach ?>
      </div>
      <div class="peek" aria-hidden="true"><?= img($destinations[0]['image'] ?? '', '', '', '400px') ?><p data-peek-name><?= e($destinations[0]['name'] ?? '') ?></p></div>
    </div>
  </div>
</section>

<section class="duo">
  <a class="duo-a" href="<?= url('ayurveda') ?>"><?= img('assets/img/photos/ayurveda.webp', 'A wooden Ayurveda treatment room with oils, flowers and a brass lamp', '', '(max-width: 760px) 100vw, 60vw') ?><span><b>Ayurveda stays</b><em>Three days to two weeks, with a doctor's consultation and daily treatment.</em></span></a>
  <a class="duo-b" href="<?= url('group-tours') ?>"><?= img('assets/img/photos/thrissur-2.webp', photo_info('thrissur-2')[0], '', '(max-width: 760px) 100vw, 40vw') ?><span><b>Group tours</b><em>Families, colleges and companies, in one vehicle with one person to call.</em></span></a>
</section>

<?php partial('_steps') ?>

<?php if ($reviews): ?>
<section class="band tight">
  <div class="wrap"><h2>From people who travelled with us</h2><div class="quotes"><?php foreach ($reviews as $r): ?><blockquote><p><?= e($r['body']) ?></p><footer><b><?= e($r['name']) ?></b><?= $r['place'] ? ', ' . e($r['place']) : '' ?><span aria-label="<?= (int) $r['rating'] ?> out of 5"><?= str_repeat('★', max(1, min(5, (int) $r['rating']))) ?></span></footer></blockquote><?php endforeach ?></div></div>
</section>
<?php endif ?>
