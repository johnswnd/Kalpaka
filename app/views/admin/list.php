<div class="bar"><h1><?= $t['many'] ?></h1><a class="btn small" href="<?= url("admin/{$t['key']}/new") ?>">Add <?= $t['one'] ?></a></div>
<?php if (!$items): ?><p class="none"><?= $t['key'] === 'reviews' ? 'No reviews yet. The home page shows this section once you add a real one.' : 'Nothing here yet.' ?></p><?php endif ?>
<ul class="items"><?php foreach ($items as $i): $edit = url("admin/{$t['key']}/{$i['id']}") ?><li<?= $i['published'] ? '' : ' class="hid"' ?>>
  <?php if (isset($t['fields']['image'])): ?><a href="<?= $edit ?>" tabindex="-1" aria-hidden="true"><?= img((string) $i['image'], '', '', '120px') ?></a><?php endif ?>
  <div><a href="<?= $edit ?>"><b><?= e($i[$t['name']]) ?></b></a><small><?php
    if ($t['key'] === 'packages') echo e($t['fields']['type']['options'][$i['type']] ?? '') . ', ' . e(duration($i)) . ', ' . ($i['price'] ? money($i['price']) : 'no price');
    elseif ($t['key'] === 'cabs') echo (int) $i['seats'] . ' seats, ' . ($i['rate_km'] ? money($i['rate_km']) . ' per km' : 'no rate');
    elseif ($t['key'] === 'destinations') echo e(CATEGORIES[$i['category']] ?? '');
    else echo e(mb_strimwidth((string) $i['body'], 0, 90, '...'));
  ?><?= $i['published'] ? '' : ', hidden' ?></small></div>
  <form method="post" action="<?= $edit ?>/toggle"><?= csrf_field() ?><button class="btn small light"><?= $i['published'] ? 'Hide' : 'Publish' ?></button></form><a class="btn small light" href="<?= $edit ?>">Edit</a></li><?php endforeach ?></ul>
