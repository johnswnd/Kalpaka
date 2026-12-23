<?php
$v = fn($k, $d = '') => e(is_scalar($old[$k] ?? null) && $old[$k] !== '' ? $old[$k] : $d);
$sel = fn($k, $x) => (string) ($old[$k] ?? '') === (string) $x ? ' selected' : '';
$er = fn($k) => isset($errors[$k]) ? '<span class="err" id="e-' . $k . '">' . e($errors[$k]) . '</span>' : '';
$bad = fn($k) => isset($errors[$k]) ? ' aria-invalid="true" aria-describedby="e-' . $k . '"' : '';
$min = date('Y-m-d');
$of = fn($t) => array_filter($options, fn($o) => $o['type'] === $t);
$pick = function (string $type, string $label) use ($of, $sel) { ?>
  <label>Package<select name="package" id="b-package" data-sum="Package"><option value=""><?= $label ?></option><?php foreach ($of($type) as $o): ?><option value="<?= e($o['slug']) ?>"<?= $sel('package', $o['slug']) ?>><?= e($o['title']) ?> (<?= e(duration($o)) ?>)</option><?php endforeach ?></select></label>
<?php };
$count = function (string $k, string $label, int $def, int $lo, int $hi) use ($v, $er, $bad) { ?>
  <label class="count"><?= $label ?><span class="stepper"><button type="button" data-step="-1" aria-label="Fewer">−</button><input type="number" inputmode="numeric" name="<?= $k ?>" id="b-<?= $k ?>" value="<?= $v($k, (string) $def) ?>" min="<?= $lo ?>" max="<?= $hi ?>" data-sum="<?= e($label) ?>"<?= $bad($k) ?>><button type="button" data-step="1" aria-label="More">+</button></span><?= $er($k) ?></label>
<?php };
$day = function (string $k, string $label) use ($v, $er, $bad, $min) { ?>
  <label><?= $label ?><input type="date" name="<?= $k ?>" id="b-<?= $k ?>" min="<?= $min ?>" value="<?= $v($k) ?>" data-sum="<?= e($label) ?>"<?= $bad($k) ?>><?= $er($k) ?></label>
<?php };
$trip = isset(TRIP_TYPES[$old['trip'] ?? '']) ? $old['trip'] : 'oneway';
?>
<section class="page-top slim"><div class="wrap"><h1>Send a booking request</h1><p>No payment now. We call you to confirm the details and the price.</p></div></section>
<section class="band tight"><div class="wrap">
  <nav class="kinds" aria-label="What would you like to book?"><?php foreach (['tour' => 'Tour package', 'cab' => 'Cab', 'ayurveda' => 'Ayurveda', 'group' => 'Group tour', 'custom' => 'Custom trip'] as $k => $t): ?><a href="<?= url("book?kind=$k") ?>"<?= $k === $kind ? ' aria-current="page"' : '' ?>><?= $t ?></a><?php endforeach ?></nav>
  <div class="book-grid">
  <form method="post" action="<?= url('book') ?>" class="panel" novalidate data-send data-book>
    <?= csrf_field() ?><input type="hidden" name="kind" value="<?= $kind ?>"><label class="hp" aria-hidden="true">Website<input name="website" tabindex="-1" autocomplete="off"></label>
    <?php if ($errors): ?><p class="errbox" role="alert"><?= e($errors['form'] ?? 'A few things need another look. They are marked below.') ?></p><?php endif ?>
    <fieldset><legend>Your trip</legend>
    <?php if ($kind === 'tour'): $pick('tour', 'Help me choose') ?>
      <div class="two"><?php $day('date', 'Travel date') ?><label>Starting from<input name="pickup" id="b-pickup" list="places" value="<?= $v('pickup') ?>" placeholder="Kochi Airport" data-sum="Starting from"></label></div>
      <div class="two"><?php $count('adults', 'Adults', 2, 1, 60); $count('children', 'Children', 0, 0, 40) ?></div>
    <?php elseif ($kind === 'cab'): ?>
      <div class="seg" role="radiogroup" aria-label="Trip type"><?php foreach (TRIP_TYPES as $k => $t): ?><label><input type="radio" name="trip" value="<?= $k ?>"<?= $k === $trip ? ' checked' : '' ?>><span><?= $t ?></span></label><?php endforeach ?></div>
      <div class="two"><label>Pickup<input name="pickup" id="b-pickup" list="places" value="<?= $v('pickup') ?>" placeholder="Kochi Airport" autocomplete="off" data-sum="Pickup"<?= $bad('pickup') ?>><?= $er('pickup') ?></label><label data-hide="local">Drop<input name="drop" id="b-drop" list="places" value="<?= $v('drop') ?>" placeholder="Munnar" autocomplete="off" data-sum="Drop"<?= $bad('drop') ?>><?= $er('drop') ?></label></div>
      <div class="two"><?php $day('date', 'Pickup date') ?><label>Pickup time<input type="time" name="time" id="b-time" value="<?= $v('time') ?>" data-sum="Pickup time"<?= $bad('time') ?>><?= $er('time') ?></label></div>
      <div class="two"><span data-only="round"><?php $day('return', 'Return date') ?></span><label data-only="airport">Flight or train number<input name="flight" id="b-flight" value="<?= $v('flight') ?>" autocomplete="off"></label></div>
      <?php $count('passengers', 'Passengers', 2, 1, 100) ?>
      <div class="cars" role="radiogroup" aria-label="Vehicle"><?php foreach ($vehicles as $x): ?><label><input type="radio" name="vehicle" value="<?= e($x['slug']) ?>" data-seats="<?= (int) $x['seats'] ?>" data-rate="<?= (int) $x['rate_km'] ?>" data-name="<?= e($x['name']) ?>"<?= ($old['vehicle'] ?? '') === $x['slug'] ? ' checked' : '' ?>><span><?= img($x['image'], '', '', '160px') ?><b><?= e($x['name']) ?></b><small><?= (int) $x['seats'] ?> seats</small></span></label><?php endforeach ?></div>
    <?php elseif ($kind === 'group'): $pick('group', 'Something else') ?>
      <label>Where to<input name="place" id="b-place" list="places" value="<?= $v('place') ?>" placeholder="Munnar and Alleppey" data-sum="Where to"<?= $bad('place') ?>><?= $er('place') ?></label>
      <div class="two"><?php $day('date', 'Travel date'); $count('people', 'People', 20, 2, 500) ?></div>
      <label>Who is travelling<select name="group" id="b-group" data-sum="Group"><?php foreach (['Family', 'Friends', 'School or college', 'Company', 'Club or association', 'Pilgrimage group'] as $g): ?><option<?= $sel('group', $g) ?>><?= $g ?></option><?php endforeach ?></select></label>
    <?php elseif ($kind === 'ayurveda'): $pick('ayurveda', 'Help me choose') ?>
      <div class="two"><?php $day('date', 'Arrival'); $day('return', 'Departure') ?></div><?php $count('guests', 'Guests', 2, 1, 40) ?>
    <?php else: $chosen = (array) ($old['places'] ?? []) ?>
      <div class="picks" role="group" aria-label="Places you want to see"><?php foreach ($destinations as $d): ?><label><input type="checkbox" name="places[]" value="<?= e($d['slug']) ?>" data-name="<?= e($d['name']) ?>"<?= in_array($d['slug'], $chosen, true) ? ' checked' : '' ?>><span><?= img($d['image'], '', '', '160px') ?><b><?= e($d['name']) ?></b></span></label><?php endforeach ?></div>
      <?php $day('date', 'Start date') ?><div class="two"><?php $count('days', 'Days', 5, 1, 60); $count('guests', 'Travellers', 2, 1, 100) ?></div>
    <?php endif ?>
      <label><span>Anything else we should know <i>optional</i></span><textarea name="message" id="b-message" rows="3" placeholder="<?= ['tour' => 'Hotel type, food, a birthday to celebrate', 'cab' => 'Child seat, stops on the way', 'ayurveda' => 'What you would like help with', 'group' => 'Budget, food, activities', 'custom' => 'What you enjoy, hotel type, budget'][$kind] ?? '' ?>"><?= $v('message') ?></textarea></label>
    </fieldset>
    <fieldset><legend>How we reach you</legend>
      <label>Your name<input name="name" id="b-name" value="<?= $v('name') ?>" autocomplete="name"<?= $bad('name') ?>><?= $er('name') ?></label>
      <div class="two"><label>Phone or WhatsApp<input type="tel" name="phone" id="b-phone" value="<?= $v('phone') ?>" autocomplete="tel" placeholder="+91"<?= $bad('phone') ?>><?= $er('phone') ?></label><label><span>Email <i>optional</i></span><input type="email" name="email" id="b-email" value="<?= $v('email') ?>" autocomplete="email"<?= $bad('email') ?>><?= $er('email') ?></label></div>
    </fieldset>
    <button class="btn wide">Send request</button>
    <p class="fine">We use your details only to handle this request. <a href="<?= url('privacy') ?>">Privacy</a></p>
  </form>
  <aside class="sum" data-summary><h2>Your request</h2><p class="sum-kind"><?= KINDS[$kind] ?></p><dl></dl><p class="fine">We confirm availability and the final price when we call.</p></aside>
  </div>
  <?php partial('_placelist') ?>
  <?php if ($kind === 'cab'): ?><script type="application/json" data-places><?= json_encode(array_map(fn($p) => [...map_xy($p[0], $p[1]), ...$p], places()), JSON_UNESCAPED_UNICODE) ?></script><?php endif ?>
</div></section>
