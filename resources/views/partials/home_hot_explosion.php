<?php
/** @var list<array<string,mixed>> $hotExplosion */
$hotExplosion = $hotExplosion ?? [];
?>
<section class="home-hot-xplode" aria-labelledby="hot-xplode-h">
  <header class="home-hot-xplode__bar">
    <h2 id="hot-xplode-h" class="home-hot-xplode__title"><span class="live-dot live-dot--sm" aria-hidden="true"></span> HOT</h2>
    <a class="home-hot-xplode__more" href="<?= e(BASE_URL) ?>/hot.php">→</a>
  </header>
  <ul class="thread-feed thread-feed--portal thread-feed--zebra thread-feed--tight home-hot-xplode__list">
    <?php foreach ($hotExplosion as $i => $p) : ?>
      <?php
        $cc = (int) $p['comment_count'];
        $pill = $i < 3 ? 'HOT' : ($cc >= 48 ? 'HOT' : null);
        $hm = 'normal';
        view('partials/home_thread_row.php', [
            'p' => $p,
            'pill' => $pill,
            'rank' => $i + 1,
            'heatMode' => $hm,
            'hideBoard' => false,
            'clean' => true,
        ]);
      ?>
    <?php endforeach; ?>
  </ul>
</section>
