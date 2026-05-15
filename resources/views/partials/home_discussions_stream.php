<?php
/** @var list<array<string,mixed>> $mainRiverFeed */
/** @var int $riverCount */
$mainRiverFeed = $mainRiverFeed ?? [];
$riverCount = isset($riverCount) ? (int) $riverCount : count($mainRiverFeed);
?>
<section class="home-discussions-premium" aria-labelledby="disc-h">
  <header class="home-discussions-premium__head">
    <h2 id="disc-h" class="home-discussions-premium__title">Latest discussions</h2>
    <a class="home-discussions-premium__more" href="<?= e(BASE_URL) ?>/forum.php">Boards</a>
  </header>
  <ul
    class="thread-feed thread-feed--clean feed-rail__list feed-rail__list--long"
    id="js-home-river"
    data-stream-url="<?= e(BASE_URL) ?>/home-stream.php"
    data-next-offset="<?= (int) $riverCount ?>"
  >
    <?php foreach ($mainRiverFeed as $p) : ?>
      <?php view('partials/home_thread_row.php', [
          'p' => $p,
          'pill' => null,
          'rank' => null,
          'heatMode' => 'normal',
          'hideBoard' => false,
          'clean' => true,
      ]); ?>
    <?php endforeach; ?>
  </ul>
  <div id="js-home-river-sentinel" class="home-river-sentinel" aria-hidden="true"></div>
</section>
