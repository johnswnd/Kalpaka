<section class="thanks"><div class="wrap">
  <svg class="tick-k" viewBox="0 0 120 120" aria-hidden="true"><path d="M28 64L52 88L94 34" pathLength="1"/></svg>
  <h1>We have your request</h1>
  <p class="lead">Our team will contact you on <?= e($b['phone'] ?: $b['email']) ?> to settle the details. Nothing is booked or charged until you agree.</p>
  <p class="ref"><span>Your reference</span><b><?= e($b['ref']) ?></b><button type="button" class="btn small light" data-copy="<?= e($b['ref']) ?>">Copy</button></p>
  <dl class="recap"><?php foreach (json_decode($b['details'], true) ?: [] as $k => $x): ?><div><dt><?= e($k) ?></dt><dd><?= nl2br(e($x)) ?></dd></div><?php endforeach ?></dl>
  <p class="btns"><?php if (digits(setting('whatsapp'))): ?><a class="btn" href="<?= e(whatsapp(booking_text($b))) ?>"><?= icon('chat') ?>Send it on WhatsApp too</a><?php endif ?><a class="btn light" href="<?= url('destinations') ?>">Look around Kerala</a></p>
</div></section>
