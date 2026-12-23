<?php $min = date('Y-m-d') ?>
<div class="booker" data-tabs>
  <div class="tabs" role="tablist" aria-label="What would you like to book?"><?php foreach (['tour' => 'Tour package', 'cab' => 'Cab', 'ayurveda' => 'Ayurveda', 'group' => 'Group tour'] as $k => $v): ?><button type="button" role="tab" id="t-<?= $k ?>" aria-controls="p-<?= $k ?>" aria-selected="<?= $k === 'tour' ? 'true' : 'false' ?>"><?= $v ?></button><?php endforeach ?></div>
  <form id="p-tour" role="tabpanel" aria-labelledby="t-tour" action="<?= url('packages') ?>" method="get">
    <label>Where to<select name="place"><option value="">Anywhere in Kerala</option><?php foreach ($destinations as $d): ?><option value="<?= e($d['slug']) ?>"><?= e($d['name']) ?></option><?php endforeach ?></select></label>
    <label>How long<select name="nights"><option value="">Any length</option><option value="1-2">1 to 2 nights</option><option value="3-4">3 to 4 nights</option><option value="5-30">5 nights or more</option></select></label>
    <button class="btn">Find packages</button>
  </form>
  <form id="p-cab" role="tabpanel" aria-labelledby="t-cab" action="<?= url('book') ?>" method="get" hidden><input type="hidden" name="kind" value="cab">
    <label>Pickup<input name="pickup" list="places" placeholder="Kochi Airport" autocomplete="off"></label>
    <label>Drop<input name="drop" list="places" placeholder="Munnar" autocomplete="off"></label>
    <label>Date<input type="date" name="date" min="<?= $min ?>"></label>
    <button class="btn">Get a cab</button>
  </form>
  <form id="p-ayurveda" role="tabpanel" aria-labelledby="t-ayurveda" action="<?= url('book') ?>" method="get" hidden><input type="hidden" name="kind" value="ayurveda">
    <label>Arrival<input type="date" name="date" min="<?= $min ?>"></label>
    <label>Guests<input type="number" name="guests" min="1" max="40" value="2"></label>
    <button class="btn">Request a stay</button>
  </form>
  <form id="p-group" role="tabpanel" aria-labelledby="t-group" action="<?= url('book') ?>" method="get" hidden><input type="hidden" name="kind" value="group">
    <label>Where to<input name="place" list="places" placeholder="Munnar" autocomplete="off"></label>
    <label>People<input type="number" name="people" min="2" max="500" value="20"></label>
    <label>Date<input type="date" name="date" min="<?= $min ?>"></label>
    <button class="btn">Plan a group tour</button>
  </form>
  <?php partial('_placelist') ?>
</div>
