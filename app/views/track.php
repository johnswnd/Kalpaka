<?php $say = ['new' => 'We have received it. We will call you soon.', 'contacted' => 'We have been in touch with you.', 'discussion' => 'We are working out the details and price with you.', 'confirmed' => 'Your booking is confirmed.', 'cancelled' => 'This request was cancelled. Send a new one any time.'] ?>
<section class="page-top"><div class="wrap"><h1>Check your request</h1><p>Enter the reference we gave you and the phone number you used.</p></div></section>
<section class="band tight"><div class="wrap narrow">
  <?php if ($b): ?><div class="panel status"><p class="meta"><?= e($b['ref']) ?></p><h2><?= e($b['subject']) ?></h2><p class="lead"><?= $say[$b['status']] ?? '' ?></p>
    <?php if ($b['status'] !== 'cancelled'): $at = array_search($b['status'], ['new', 'contacted', 'discussion', 'confirmed']) ?><ol class="prog"><?php foreach (['Received', 'Contacted', 'In discussion', 'Confirmed'] as $i => $t): ?><li<?= $i <= $at ? ' class="on"' : '' ?>><?= $t ?></li><?php endforeach ?></ol><?php endif ?>
    <?php if ($b['travel_date']): ?><p>Travel date: <b><?= nice_date($b['travel_date']) ?></b></p><?php endif ?><a class="btn light" href="<?= url('contact') ?>">Ask us about it</a></div>
  <?php else: ?><form method="post" action="<?= url('track') ?>" class="panel"><?= csrf_field() ?><?php if ($error): ?><p class="errbox" role="alert"><?= e($error) ?></p><?php endif ?>
    <label>Reference<input name="ref" id="t-ref" placeholder="KH-" required autocomplete="off"></label><label>Phone number<input type="tel" name="phone" id="t-phone" required autocomplete="tel"></label><button class="btn">Check status</button></form><?php endif ?>
</div></section>
