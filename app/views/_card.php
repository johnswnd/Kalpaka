<?php /** @var array $p */ $stops = place_names($p['places']) ?>
<article class="card" data-card data-nights="<?= (int) $p['nights'] ?>" data-theme="<?= e($p['theme']) ?>" data-places="<?= e($p['places']) ?>" data-slug="<?= e($p['slug']) ?>" data-text="<?= e(mb_strtolower($p['title'] . ' ' . $p['summary'] . ' ' . $p['places'])) ?>">
  <a class="card-img" href="<?= url('packages/' . $p['slug']) ?>" tabindex="-1" aria-hidden="true"><?= img($p['image'], '', '', '(max-width: 700px) 90vw, 400px') ?></a>
  <p class="nights"><?= e(duration($p)) ?></p>
  <button class="heart" type="button" data-save="<?= e($p['slug']) ?>" aria-pressed="false" aria-label="Save <?= e($p['title']) ?>"><?= icon('heart') ?></button>
  <div class="card-body">
    <h3><a href="<?= url('packages/' . $p['slug']) ?>"><?= e($p['title']) ?></a></h3>
    <?php if ($stops): ?><p class="stops"><?= icon('pin') ?><span><?= e(implode(', ', count($stops) > 3 ? [...array_slice($stops, 0, 2), (count($stops) - 2) . ' more'] : $stops)) ?></span></p><?php endif ?>
    <p><?= e($p['summary']) ?></p>
    <?php if ($p['group_size']): ?><p class="stops"><?= icon('users') ?><span><?= e($p['group_size']) ?></span></p><?php endif ?>
    <div class="card-end"><span class="price"><?php if ($p['price']): ?><b><?= money($p['price']) ?></b> <?= e($p['price_note'] ?: 'per person') ?><?php else: ?>Price on request<?php endif ?></span><a class="btn small" href="<?= url('book?package=' . $p['slug']) ?>" aria-label="Book <?= e($p['title']) ?>">Book</a></div>
  </div>
</article>
