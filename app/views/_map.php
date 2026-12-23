<?php
/** The Kerala map. $pins: 'destinations' shows linked pins; the route line is drawn by site.js. */
$P = places();
?>
<div class="kmap" data-map>
<svg viewBox="-60 -20 690 1050" role="img" aria-label="Map of Kerala">
  <path class="land" d="<?= trim(file_get_contents(dirname(__DIR__) . '/kerala.path')) ?>"/>
  <?php foreach ([[-10, 560], [40, 760], [-45, 860], [20, 300]] as [$x, $y]): ?><path class="wave" d="M<?= "$x $y" ?>q12-13 24 0t24 0 24 0"/><?php endforeach ?><text class="sea" x="-50" y="660">Arabian Sea</text>
  <path class="route-bg" d=""/><path class="route" d=""/>
  <?php foreach ($P as $n => [$lat, $lng]): [$x, $y] = map_xy($lat, $lng); if (str_contains($n, 'Airport')) continue; $left = in_array($n, ['Alleppey', 'Kochi', 'Varkala', 'Kovalam', 'Guruvayur', 'Kozhikode', 'Marari'], true); $minor = in_array($n, ['Marari', 'Kumarakom', 'Kottayam', 'Guruvayur', 'Palakkad', 'Vagamon', 'Trivandrum'], true) ?>
  <g class="pt<?= $minor ? ' minor' : '' ?>" data-pt="<?= e($n) ?>" transform="translate(<?= "$x $y" ?>)"><circle r="7"/><text x="<?= $left ? -14 : 14 ?>" y="8"<?= $left ? ' text-anchor="end"' : '' ?>><?= e($n) ?></text></g>
  <?php endforeach ?>
  <g class="car" data-car><circle r="19"/><path d="M-9 4V0l2.500-6h13L9 0v4ZM-9 0H9M-5.500 4v3M5.500 4v3"/></g>
</svg>
<script type="application/json" data-places><?= json_encode(array_map(fn($p) => [...map_xy($p[0], $p[1]), ...$p], $P), JSON_UNESCAPED_UNICODE) ?></script>
</div>
