<?php /** @var array $p */ $stops = place_names($p['places']) ?>
<article class="card" data-card data-nights="<?= (int) $p['nights'] ?>" data-theme="<?= e($p['theme']) ?>" data-places="<?= e($p['places']) ?>" data-slug="<?= e($p['slug']) ?>" data-text="<?= e(mb_strtolower($p['title'] . ' ' . $p['summary'] . ' ' . $p['places'])) ?>">
  <div class="card-img" style="view-transition-name:pk-<?= e($p['slug']) ?>"><?= img($p['image'], '', '', '(max-width: 760px) 85vw, 640px') ?></div>
  <button class="heart" type="button" data-save="<?= e($p['slug']) ?>" aria-pressed="false" aria-label="Save <?= e($p['title']) ?>"><?= icon('heart') ?></button>
  <div class="card-body">
    <h3><a href="<?= url('packages/' . $p['slug']) ?>"><?= e($p['title']) ?></a></h3>
    <p class="card-sum"><?= e($p['summary']) ?></p>
    <p class="card-facts"><b><?= e(duration($p)) ?></b><?php if ($stops): ?><span><?= e(implode(', ', count($stops) > 3 ? [...array_slice($stops, 0, 2), (count($stops) - 2) . ' more'] : $stops)) ?></span><?php endif ?><?php if ($p['group_size']): ?><span><?= e($p['group_size']) ?></span><?php endif ?></p>
    <p class="card-end"><span class="price"><?php if ($p['price']): ?><b><?= money($p['price']) ?></b> <?= e($p['price_note'] ?: 'per person') ?><?php else: ?>Price on request<?php endif ?></span><a class="book" href="<?= url('book?package=' . $p['slug']) ?>" aria-label="Book <?= e($p['title']) ?>">Book<?= icon('arrow') ?></a></p>
  </div>
</article>
