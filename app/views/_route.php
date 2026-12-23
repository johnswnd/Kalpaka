<form id="cab-route" class="route-form" data-route action="<?= url('book') ?>" method="get"><input type="hidden" name="kind" value="cab">
  <label>Pickup<select name="pickup"><?php foreach (array_keys(places()) as $n): ?><option<?= $n === 'Kochi' ? ' selected' : '' ?>><?= e($n) ?></option><?php endforeach ?></select></label>
  <button type="button" class="swap" data-swap aria-label="Swap pickup and drop"><?= icon('swap') ?></button>
  <label>Drop<select name="drop"><?php foreach (array_keys(places()) as $n): ?><option<?= $n === 'Munnar' ? ' selected' : '' ?>><?= e($n) ?></option><?php endforeach ?></select></label>
  <p class="dist" aria-live="polite"><b data-km>About 130 km</b><span data-hrs>around 4 hours by road</span></p>
  <button class="btn">Book this cab</button>
</form>
