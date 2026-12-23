<section class="hero">
  <div class="wrap hero-in">
    <div class="hero-text">
      <h1><?= e(setting('hero_title')) ?></h1>
      <p><?= e(setting('hero_text')) ?></p>
    </div>
    <svg class="k" viewBox="60 60 760 880" role="img" aria-label="The Kalpak K, with a houseboat, a cliff beach and tea hills showing through it">
      <defs><?php foreach (['a' => 'M190 170V830', 'b' => 'M450 395L700 190', 'c' => 'M450 625L700 815'] as $id => $d): ?><mask id="k<?= $id ?>" maskUnits="userSpaceOnUse" x="0" y="0" width="900" height="1000"><path d="<?= $d ?>" pathLength="1" stroke="#fff" stroke-width="<?= $id === 'a' ? 236 : 206 ?>" stroke-linecap="round"/></mask><?php endforeach ?></defs>
      <g mask="url(#ka)"><rect x="60" y="40" width="270" height="930" fill="#2DB31A"/><image href="<?= url('assets/img/photos/backwaters.webp') ?>" x="-640" y="20" width="1440" height="960" preserveAspectRatio="xMidYMid slice"/></g>
      <g mask="url(#kb)"><rect x="330" y="60" width="490" height="470" fill="#1A8FE3"/><image href="<?= url('assets/img/photos/cliff-beach.webp') ?>" x="180" y="70" width="690" height="460" preserveAspectRatio="xMidYMid slice"/></g>
      <g mask="url(#kc)"><rect x="330" y="500" width="490" height="440" fill="#7DCB0E"/><image href="<?= url('assets/img/photos/tea-hills.webp') ?>" x="210" y="500" width="690" height="460" preserveAspectRatio="xMidYMid slice"/></g>
    </svg>
  </div>
  <div class="wrap"><?php partial('_dock', compact('vehicles', 'destinations')) ?></div>
</section>

<section class="band" id="places-band">
  <div class="wrap row-head"><h2>Pick a place to start</h2><a class="more" href="<?= url('destinations') ?>">All destinations<?= icon('arrow') ?></a></div>
  <div class="rail" data-rail tabindex="0" aria-label="Destinations"><?php foreach ($destinations as $d) partial('_poster', ['d' => $d]) ?></div>
</section>

<section class="band packs">
  <div class="wrap">
    <div class="row-head"><h2>Trips people ask for</h2><a class="more" href="<?= url('packages') ?>">All packages<?= icon('arrow') ?></a></div>
    <div class="cards four"><?php foreach ($packages as $p) partial('_card', ['p' => $p]) ?></div>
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

<section class="ayur">
  <?= img('assets/img/photos/ayurveda.webp', 'A wooden Ayurveda treatment room with oils, flowers and a brass lamp', '', '100vw') ?>
  <div class="wrap"><div class="ayur-card"><h2>Rest is part of the plan</h2><p>Ayurveda stays from three days to two weeks, with a doctor's consultation, daily treatment and simple food. Add one to the end of a tour, or come only for this.</p><a class="btn" href="<?= url('ayurveda') ?>">See Ayurveda stays</a></div></div>
</section>

<section class="band group-band">
  <div class="wrap split">
    <div class="pillphotos"><?= img('assets/img/photos/fort-kochi.webp', 'Travellers walking past the Chinese fishing nets in Fort Kochi', '', '40vw') ?><?= img('assets/img/scenes/thrissur.svg', 'Thrissur Pooram, with parasols and elephants') ?></div>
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
