<?php
/** @var list<array<string,mixed>> $tuningWall */
$tuningWall = $tuningWall ?? [];
if ($tuningWall === []) {
    return;
}
?>
<section class="home-twall home-twall--dense" aria-label="튜닝·정비 비주얼">
  <div class="home-twall__grid">
    <?php foreach (array_slice($tuningWall, 0, 18) as $j => $p) : ?>
      <?php
        $u = post_url((int) $p['id'], (string) $p['slug']);
        $thumb = post_river_thumb_url($p);
        $mod = ($j % 5 === 0) ? ' home-twall__tile--tall' : (($j % 4 === 2) ? ' home-twall__tile--wide' : '');
      ?>
      <a class="home-twall__tile<?= e($mod) ?>" href="<?= e($u) ?>">
        <img src="<?= e($thumb) ?>" alt="" loading="lazy" decoding="async" width="320" height="200">
        <span class="home-twall__cap"><?= e((string) ($p['title'] ?? '')) ?></span>
      </a>
    <?php endforeach; ?>
  </div>
</section>
