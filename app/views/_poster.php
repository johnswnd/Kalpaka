<?php /** @var array $d */ ?>
<a class="poster" href="<?= url('destinations/' . $d['slug']) ?>" data-cat="<?= e($d['category']) ?>" style="view-transition-name:ds-<?= e($d['slug']) ?>">
  <?= img($d['image'], '', '', '(max-width: 760px) 60vw, 480px') ?>
  <span><b><?= e($d['name']) ?></b><small><?= e($d['tagline']) ?></small></span>
</a>
