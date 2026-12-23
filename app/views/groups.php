<section class="grp-hero"><div class="wrap split"><div><h1>Group tours, with one person to call</h1><p class="lead">For families, colleges, companies, clubs and temple or church groups. We match the vehicle, rooms and pace to the people coming.</p><p class="btns"><a class="btn" href="<?= url('book?kind=group') ?>">Plan a group tour</a></p></div><?php partial('_pair') ?></div></section>
<section class="band"><div class="wrap"><h2>Group tours to start from</h2><div class="cards swipe"><?php foreach ($packages as $p) partial('_card', ['p' => $p]) ?></div></div></section>
<section class="band packs"><div class="wrap"><h2>Which vehicle fits your group</h2><div class="sizes">
  <?php foreach ([['mpv', 'Up to 6', 'Innova class', 20], ['traveller', '7 to 12', 'Tempo traveller', 42], ['coach', '13 to 50', 'Tourist coach', 100]] as [$i, $n, $t, $w]): ?><div><?= img("assets/img/cabs/$i.svg", $t) ?><p><b><?= $n ?> people</b><?= $t ?></p></div><?php endforeach ?>
</div></div></section>
<?php partial('_steps') ?>
