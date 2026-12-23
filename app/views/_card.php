<?php /** @var array $p */ $stops = place_names($p['places']) ?>
<article class="card" data-card data-nights="<?= (int) $p['nights'] ?>" data-theme="<?= e($p['theme']) ?>" data-places="<?= e($p['places']) ?>" data-slug="<?= e($p['slug']) ?>" data-text="<?= e(mb_strtolower($p['title'] . ' ' . $p['summary'] . ' ' . $p['places'])) ?>">
  <div class="card-img" style="view-transition-name:pk-<?= e($p['slug']) ?>"><?= img($p['image'], '', '', '(max-width: 760px) 85vw, 640px') ?></div>
  <button class="heart" type="button" data-save="<?= e($p['slug']) ?>" aria-pressed="false" aria-label="Save <?= e($p['title']) ?>"><?= icon('heart') ?></button>
  <div class="card-body">
    <h3><a href="<?= url('packages/' . $p['slug']) ?>"><?= e($p['title']) ?></a></h3>
    <p class="card-sum"><?= e($p['summary']) ?></p>
    <p class="card-facts"><b><?= e(duration($p)) ?></b><?php if ($p['group_size']): ?><span><?= e($p['group_size']) ?></span><?php endif ?></p>
    <?php if ($stops): $n = count($stops); $legs = $n > 4 ? [...array_slice($stops, 0, 2), '+' . ($n - 3) . ' more', $stops[$n - 1]] : $stops ?><ol class="legs"><?php foreach ($legs as $l): ?><li><?= e($l) ?></li><?php endforeach ?></ol><?php endif ?>
    <p class="card-end"><span class="price"><?php if ($p['price']): ?><b><?= money($p['price']) ?></b> <?= e($p['price_note'] ?: 'per person') ?><?php else: ?>Price on request<?php endif ?></span><a class="book" href="<?= url('book?package=' . $p['slug']) ?>" aria-label="Book <?= e($p['title']) ?>">Book<?= icon('arrow') ?></a></p>
  </div>
</article>
