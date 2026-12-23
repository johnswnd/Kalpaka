<section class="blue first"><div class="wrap cab-grid"><div><h1>A cab and a driver, anywhere in Kerala</h1><p class="lead">Choose two places to see the distance and driving time, then send the request. We confirm the car and the fare on the phone.</p><?php partial('_route') ?><p class="fine">Distances are estimates. The driver takes the best road on the day.</p></div><?php partial('_map') ?></div></section>
<section class="band"><div class="wrap"><h2>Choose your vehicle</h2><div class="fleet"><?php foreach ($vehicles as $v): ?>
  <article><div class="fleet-img"><?= img($v['image'], $v['name'], '', '400px') ?></div><h3><?= e($v['name']) ?></h3><p><?= e($v['examples']) ?></p>
  <ul class="spec"><li><?= icon('users') ?><?= (int) $v['seats'] ?> seats</li><li><?= icon('bag') ?><?= (int) $v['bags'] ?> bags</li></ul><p class="for"><?= e($v['best_for']) ?></p>
  <ul class="ticks"><?php foreach (lines($v['features']) as $f): ?><li><?= icon('check') ?><?= e($f) ?></li><?php endforeach ?></ul>
  <div class="card-end"><span class="price"><?= $v['rate_km'] ? '<b>' . money($v['rate_km']) . '</b> per km' : 'Fare on request' ?></span><a class="btn small" href="<?= url('book?kind=cab&vehicle=' . $v['slug']) ?>">Book</a></div></article>
<?php endforeach ?></div></div></section>
<section class="band trips"><div class="wrap"><div class="cab-photo"><?= img('assets/img/photos/cab-munnar.webp', photo_info('cab-munnar')[0], '', '100vw') ?></div><h2>Four ways to hire</h2><div class="ways">
  <?php foreach ([['airport', 'Airport transfer', 'Give us the flight number and the driver waits for you, even if it lands late.'], ['oneway', 'One way', 'From one town to another, without paying to come back.'], ['round', 'Round trip', 'The same car and driver stay with you for the whole trip.'], ['local', 'Local, by the day', 'A car for sightseeing, shopping or a wedding, for as long as you need it.']] as [$k, $t, $x]): ?><a href="<?= url("book?kind=cab&trip=$k") ?>"><b><?= $t ?></b><span><?= $x ?></span><?= icon('arrow') ?></a><?php endforeach ?>
</div></div></section>
<?php partial('_steps') ?>
