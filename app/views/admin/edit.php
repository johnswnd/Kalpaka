<p class="crumb"><a href="<?= url("admin/{$t['key']}") ?>"><?= $t['many'] ?></a></p>
<div class="bar"><h1><?= e($title) ?></h1><?php if ($id && $t['public'] && $item['published']): ?><a class="btn small light" href="<?= url($t['public'] . $item['slug']) ?>">See it on the website</a><?php endif ?></div>
<?php if ($errors): ?><p class="errbox" role="alert">Some fields need another look. Nothing was saved.</p><?php endif ?>
<form method="post" enctype="multipart/form-data" class="panel form" action="<?= url("admin/{$t['key']}/" . ($id ?: 'new')) ?>"><?= csrf_field() ?>
<?php foreach ($t['fields'] as $k => $f) partial('admin/_field', ['k' => $k, 'f' => $f, 'v' => $item[$k] ?? '', 'err' => $errors[$k] ?? null]) ?>
<div class="full save"><button class="btn">Save</button></div></form>
<?php if ($id): ?><details class="del"><summary>Delete this <?= $t['one'] ?></summary><form method="post" action="<?= url("admin/{$t['key']}/$id/delete") ?>"><?= csrf_field() ?><p>This cannot be undone. To take it off the website for now, hide it instead.</p><button class="btn small red">Delete for good</button></form></details><?php endif ?>
