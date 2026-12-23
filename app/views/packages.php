<section class="page-top"><div class="wrap"><h1>Kerala tour packages</h1><p>Each one is a starting point. Change the days, the places or the hotels when we call you.</p></div></section>
<section class="band tight"><div class="wrap" data-filter>
  <div class="filters" role="search">
    <label class="grow">Search<input type="search" id="f-text" data-f="text" placeholder="Munnar, honeymoon, houseboat"></label>
    <label>Place<select id="f-place" data-f="place"><option value="">Anywhere</option><?php foreach ($destinations as $d): ?><option value="<?= e($d['slug']) ?>"><?= e($d['name']) ?></option><?php endforeach ?></select></label>
    <label>Length<select id="f-nights" data-f="nights"><option value="">Any length</option><option value="1-2">1 to 2 nights</option><option value="3-4">3 to 4 nights</option><option value="5-30">5 nights or more</option></select></label>
  </div>
  <div class="chips" role="group" aria-label="Trip type"><button type="button" data-chip="" aria-pressed="true">All</button><?php foreach (array_unique(array_column($packages, 'theme')) as $t): ?><button type="button" data-chip="<?= e($t) ?>" aria-pressed="false"><?= e($t) ?></button><?php endforeach ?><button type="button" data-chip="__saved" aria-pressed="false"><?= icon('heart') ?>Saved</button></div>
  <div class="cards"><?php foreach ($packages as $p) partial("_card", ["p" => $p]) ?><a class="tile" href="<?= url("book?kind=custom") ?>"><?= img('assets/img/photos/vagamon-2.webp', '', '', '(max-width: 760px) 100vw, 700px') ?><b>Make your own</b><span>Pick the places and the days. We plan the rest.</span><?= icon("arrow") ?></a></div>
  <div class="empty" data-empty hidden><h2>No package matches that</h2><p>Clear the filters, or tell us what you want and we will plan it.</p><button class="btn light" type="button" data-clear>Clear filters</button> <a class="btn" href="<?= url('book?kind=custom') ?>">Plan a custom trip</a></div>
</div></section>
