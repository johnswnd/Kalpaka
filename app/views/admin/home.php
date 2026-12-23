<h1>Dashboard</h1>
<div class="stats"><?php foreach ($stats as $k => [$n, $s]): ?><a href="<?= url('admin/bookings' . ($s ? "?status=$s" : '')) ?>" class="<?= $s ?: 'all' ?>"><b><?= (int) $n ?></b><?= $k ?></a><?php endforeach ?></div>
<?php if ($todo): ?><section class="todo"><h2>Before you launch</h2><ul><?php foreach ($todo as [$t, $l]): ?><li><a href="<?= url("admin/$l") ?>"><?= e($t) ?><?= icon('arrow') ?></a></li><?php endforeach ?></ul></section><?php endif ?>
<section><h2>Latest requests</h2><?php if ($recent) partial('admin/_rows', ['items' => $recent]); else echo '<p class="none">No requests yet. They appear here as soon as someone sends the booking form.</p>' ?></section>
<?php if ($soon): ?><section><h2>Travelling soon</h2><?php partial('admin/_rows', ['items' => $soon]) ?></section><?php endif ?>
