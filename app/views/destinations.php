<section class="page-top"><div class="wrap"><h1>Where to go in Kerala</h1><p>The state is a narrow strip between hills and sea, so two or three of these fit easily into one trip.</p></div></section>
<section class="band tight"><div class="wrap" data-filter>
  <div class="chips" role="group" aria-label="Kind of place"><button type="button" data-chip="" aria-pressed="true">All</button><?php foreach (CATEGORIES as $k => $v): ?><button type="button" data-chip="<?= $k ?>" aria-pressed="false"><?= $v ?></button><?php endforeach ?></div>
  <div class="posters"><?php foreach ($destinations as $d) partial("_poster", ["d" => $d]) ?><a class="tile" href="<?= url("book?kind=custom") ?>"><?= img('assets/img/photos/munnar-2.webp', '', '', '(max-width: 760px) 100vw, 700px') ?><b>Not sure?</b><span>Tell us your days and we will suggest a route.</span><?= icon("arrow") ?></a></div>
</div></section>
<section class="taxi"><div class="wrap cab-grid"><div><h2>See how far apart they are</h2><p class="lead">Choose two places to see the route, the distance and the driving time.</p><?php partial('_route') ?></div><?php partial('_map') ?></div></section>
