<?php /** @var array $d */ ?>
<a class="poster" href="<?= url('destinations/' . $d['slug']) ?>" data-best="<?= months($d['best_time']) ?>" data-cat="<?= e($d['category']) ?>">
  <?= img($d['image'], $d['name'] . ': ' . $d['tagline'], '', '320px') ?>
  <span><i lang="ml"><?= e($d['name_ml']) ?></i><b><?= e($d['name']) ?></b><small><?= e($d['tagline']) ?></small></span>
</a>
