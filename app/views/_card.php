<?php /** @var array $p */ ?>
<article class="card" data-card data-nights="<?= (int) $p['nights'] ?>" data-theme="<?= e($p['theme']) ?>" data-places="<?= e($p['places']) ?>" data-slug="<?= e($p['slug']) ?>" data-text="<?= e(mb_strtolower($p['title'] . ' ' . $p['summary'] . ' ' . $p['places'])) ?>">
  <a class="card-img" href="<?= url('packages/' . $p['slug']) ?>" tabindex="-1" aria-hidden="true"><?= img($p['image'], '', '', '(max-width: 700px) 90vw, 400px') ?></a>
  <button class="heart" type="button" data-save="<?= e($p['slug']) ?>" aria-pressed="false" aria-label="Save <?= e($p['title']) ?>"><?= icon('heart') ?></button>
  <div class="card-body">
    <p class="meta"><?= e(duration($p)) ?><?= $p['group_size'] ? ', ' . e($p['group_size']) : '' ?></p>
    <h3><a href="<?= url('packages/' . $p['slug']) ?>"><?= e($p['title']) ?></a></h3>
    <p><?= e($p['summary']) ?></p>
    <div class="card-end"><span class="price"><?php if ($p['price']): ?><b><?= money($p['price']) ?></b> <?= e($p['price_note'] ?: 'per person') ?><?php else: ?>Price on request<?php endif ?></span><a class="round" href="<?= url('book?package=' . $p['slug']) ?>" aria-label="Book <?= e($p['title']) ?>"><?= icon('arrow') ?></a></div>
  </div>
</article>
