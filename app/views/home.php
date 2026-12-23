<?php $min = date('Y-m-d'); $count = (int) val("SELECT COUNT(*) FROM packages WHERE published=1 AND type='tour'") ?>
<section class="choose" data-choose>
  <div class="wrap choose-head"><h1><?= e(setting('hero_title')) ?></h1><p><?= e(setting('hero_text')) ?></p></div>
  <div class="doors">
    <div class="door tour">
      <?= img('assets/img/photos/munnar.webp', '', 'loading="eager" fetchpriority="high"', '(max-width: 760px) 100vw, 70vw') ?>
      <a class="door-link" href="<?= url('packages') ?>" data-door="d-tour"><b>Tour packages</b><span>Stay, cab and a day-by-day plan</span><i><?= icon('arrow') ?></i></a>
      <div class="door-form" id="d-tour" hidden>
        <form action="<?= url('packages') ?>" method="get">
          <label>Where to<select name="place"><option value="">Anywhere</option><?php foreach ($destinations as $d): ?><option value="<?= e($d['slug']) ?>"><?= e($d['name']) ?></option><?php endforeach ?></select></label>
          <label>How long<select name="nights"><option value="">Any length</option><option value="1-2">1 to 2 nights</option><option value="3-4">3 to 4 nights</option><option value="5-30">5 nights or more</option></select></label>
          <button class="btn">Find packages</button>
        </form>
        <p><a href="<?= url('packages') ?>">See all <?= $count ?> packages</a><a href="<?= url('book?kind=custom') ?>">Plan my own trip</a></p>
      </div>
    </div>
    <div class="door cab">
      <?= img('assets/img/photos/cab-door.webp', '', 'loading="eager"', '(max-width: 760px) 100vw, 70vw') ?>
      <a class="door-link" href="<?= url('cabs') ?>" data-door="d-cab"><b>Cab with driver</b><span>Airport, one way or round trip</span><i><?= icon('arrow') ?></i></a>
      <div class="door-form" id="d-cab" hidden>
        <form action="<?= url('book') ?>" method="get" data-quick><input type="hidden" name="kind" value="cab">
          <label>Pickup<input name="pickup" list="places" placeholder="Kochi Airport" autocomplete="off"></label>
          <label>Drop<input name="drop" list="places" placeholder="Munnar" autocomplete="off"></label>
          <label class="when">Date<input type="date" name="date" min="<?= $min ?>"></label>
          <button class="btn blue-btn">Get this cab</button>
        </form>
        <p><span data-est aria-live="polite"></span><a href="<?= url('cabs') ?>">See all vehicles</a></p>
      </div>
    </div>
  </div>
  <nav class="wrap also" aria-label="Other ways to travel"><a href="<?= url('ayurveda') ?>">Ayurveda stay</a><a href="<?= url('group-tours') ?>">Group tour</a><a href="<?= url('book?kind=custom') ?>">Plan my own trip</a></nav>
  <?php partial('_placelist') ?>
</section>

<section class="band packs">
  <div class="wrap">
    <div class="row-head"><h2>Trips people ask for</h2><a class="more" href="<?= url('packages') ?>">All packages<?= icon('arrow') ?></a></div>
    <div class="cards four swipe"><?php foreach ($packages as $p) partial('_card', ['p' => $p]) ?></div>
    <a class="custom" href="<?= url('book?kind=custom') ?>"><span><b>None of these quite right?</b> Pick the places and days, and we will plan the rest.</span><span class="btn light">Plan a custom trip</span></a>
  </div>
</section>

<section class="blue">
  <div class="wrap cab-grid">
    <div>
      <h2>Tell us two places. We bring the cab.</h2>
      <p class="lead">Airport pickups, one way drops, round trips and full days of sightseeing, always with a driver.</p>
      <?php partial('_route') ?>
      <div class="cabs-strip"><?php foreach ($vehicles as $v): ?><a href="<?= url('book?kind=cab&vehicle=' . $v['slug']) ?>"><?= img($v['image'], $v['name'], '', '200px') ?><b><?= e($v['name']) ?></b><small><?= (int) $v['seats'] ?> seats</small></a><?php endforeach ?></div>
    </div>
    <?php partial('_map') ?>
  </div>
</section>

<section class="band places-band" data-months>
  <div class="wrap"><div class="row-head"><h2>When are you coming?</h2><a class="more" href="<?= url('destinations') ?>">All destinations<?= icon('arrow') ?></a></div>
    <div class="months" role="group" aria-label="Month of travel"><button type="button" data-m="" aria-pressed="true">Any month</button><?php foreach (['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'] as $i => $m): ?><button type="button" data-m="<?= $i + 1 ?>" aria-pressed="false"><?= $m ?></button><?php endforeach ?></div>
    <p class="month-note" aria-live="polite"><span data-note>Pick a month to see which places are at their best.</span> <a href="<?= url('ayurveda') ?>" data-rain hidden>See Ayurveda stays</a></p>
  </div>
  <div class="rail" data-rail tabindex="0" aria-label="Destinations"><?php foreach ($destinations as $d) partial('_poster', ['d' => $d]) ?></div>
</section>

<section class="ayur">
  <?= img('assets/img/photos/ayurveda.webp', 'A wooden Ayurveda treatment room with oils, flowers and a brass lamp', '', '100vw') ?>
  <div class="wrap"><div class="ayur-card"><h2>Rest is part of the plan</h2><p>Ayurveda stays from three days to two weeks, with a doctor's consultation, daily treatment and simple food. Add one to the end of a tour, or come only for this.</p><a class="btn" href="<?= url('ayurveda') ?>">See Ayurveda stays</a></div></div>
</section>

<section class="band group-band">
  <div class="wrap split">
    <?php partial('_pair') ?>
    <div><h2>Coming with twenty people?</h2><p class="lead">Families, colleges and companies travel in one vehicle, stay side by side and have one person to call. Tell us the headcount and we work out the coach, rooms and route.</p>
    <a class="btn" href="<?= url('group-tours') ?>">See group tours</a></div>
  </div>
</section>

<?php partial('_steps') ?>

<?php if ($reviews): ?>
<section class="band">
  <div class="wrap"><h2>From people who travelled with us</h2><div class="quotes"><?php foreach ($reviews as $r): ?><blockquote><p><?= e($r['body']) ?></p><footer><b><?= e($r['name']) ?></b><?= $r['place'] ? ', ' . e($r['place']) : '' ?><span aria-label="<?= (int) $r['rating'] ?> out of 5"><?= str_repeat('★', max(1, min(5, (int) $r['rating']))) ?></span></footer></blockquote><?php endforeach ?></div></div>
</section>
<?php endif ?>
