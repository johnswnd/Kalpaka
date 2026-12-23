<?php $v = fn($k) => e(is_string($old[$k] ?? null) ? $old[$k] : ''); $er = fn($k) => isset($errors[$k]) ? '<span class="err" id="e-' . $k . '">' . e($errors[$k]) . '</span>' : ''; ?>
<section class="page-top"><div class="wrap"><h1>Talk to us</h1><p>Ask about a route, a price or a date. For a booking, the <a href="<?= url('book') ?>">booking form</a> is quicker.</p></div></section>
<section class="band tight"><div class="wrap contact-grid">
  <form method="post" action="<?= url('book') ?>" class="panel" novalidate data-send>
    <?= csrf_field() ?><input type="hidden" name="kind" value="contact"><label class="hp" aria-hidden="true">Website<input name="website" tabindex="-1" autocomplete="off"></label>
    <?= $er('form') ?>
    <label>Your name<input name="name" id="c-name" value="<?= $v('name') ?>" autocomplete="name" required><?= $er('name') ?></label>
    <div class="two"><label>Phone or WhatsApp<input type="tel" name="phone" id="c-phone" value="<?= $v('phone') ?>" autocomplete="tel"><?= $er('phone') ?></label><label>Email<input type="email" name="email" id="c-email" value="<?= $v('email') ?>" autocomplete="email"><?= $er('email') ?></label></div>
    <label>Message<textarea name="message" id="c-message" rows="6" required><?= $v('message') ?></textarea><?= $er('message') ?></label>
    <button class="btn">Send message</button>
  </form>
  <div class="ways-in">
    <?php $any = false; foreach ([['phone', 'phone', 'Call', phone_href()], ['whatsapp', 'chat', 'WhatsApp', whatsapp('Hello Kalpak Holidays')], ['email', 'mail', 'Email', 'mailto:' . setting('email')]] as [$k, $i, $t, $h]): if (!setting($k)) continue; $any = true ?><a href="<?= e($h) ?>"><?= icon($i) ?><span><small><?= $t ?></small><b><?= e(setting($k)) ?></b></span></a><?php endforeach ?>
    <?php if (setting('address')): $any = true ?><p><?= icon('pin') ?><span><small>Office</small><b><?= nl2br(e(setting('address'))) ?></b></span></p><?php endif ?>
    <?php if (setting('hours')): ?><p><?= icon('clock') ?><span><small>Hours</small><b><?= e(setting('hours')) ?></b></span></p><?php endif ?>
    <?php if (!$any): ?><div class="note"><h2>We reply to every message</h2><p>Leave a phone number and tell us when to call.</p></div><?php endif ?>
    <?php if (setting('address')): ?><iframe title="Map to our office" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="https://www.google.com/maps?q=<?= rawurlencode(setting('map_query', setting('address'))) ?>&output=embed"></iframe><?php else: ?><?= img('assets/img/scenes/alleppey.svg', 'A houseboat on the backwaters at sunset') ?><?php endif ?>
  </div>
</div></section>
