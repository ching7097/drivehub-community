<?php
/** @var list<array<string,mixed>> $mainRiverFeed */
$mainRiverFeed = $mainRiverFeed ?? [];
$riverCount = isset($riverCount) ? (int) $riverCount : count($mainRiverFeed);
?>
<div class="layout-grid home-layout-premium">
  <div class="content home-community home-community--premium">

    <?php if ($msg = flash_get('success')) : ?><p class="flash ok"><?= e($msg) ?></p><?php endif; ?>
    <?php if ($msg = flash_get('error')) : ?><p class="flash err"><?= e($msg) ?></p><?php endif; ?>

    <?php view('partials/home_hero_premium.php', [
        'heroSlides' => $heroSlides ?? [],
        'heroViral' => $heroViral ?? null,
        'homeStats' => $homeStats ?? [],
        'homeActivityPulse' => $homeActivityPulse ?? [],
        'hottestBoard' => $hottestBoard ?? '',
        'liveActivity' => $liveActivity ?? [],
        'trendingTopicTitle' => $trendingTopicTitle ?? '',
    ]); ?>

    <nav class="home-nav-min" aria-label="Shortcuts">
      <a href="<?= e(BASE_URL) ?>/write.php">Write</a>
      <a href="<?= e(BASE_URL) ?>/hot.php">Trending</a>
      <a href="<?= e(BASE_URL) ?>/best.php">Best</a>
      <a href="<?= e(BASE_URL) ?>/forum.php">Boards</a>
      <a href="<?= e(hubs_directory_url()) ?>">Brand hubs</a>
      <a href="<?= e(BASE_URL) ?>/search.php">Search</a>
    </nav>

    <?php view('partials/home_chaos_ticker.php', ['storyTickerLines' => $storyTickerLines ?? []]); ?>

    <?php view('partials/home_trending_scroller.php', ['trendingPosts' => $trendingStrip ?? []]); ?>

    <?php view('partials/home_brand_hubs_strip.php', ['brandHubStrip' => $brandHubStrip ?? []]); ?>

    <?php view('partials/home_visual_pinboard.php', ['pins' => $visualPins ?? []]); ?>

    <?php view('partials/home_discussions_stream.php', [
        'mainRiverFeed' => $mainRiverFeed,
        'riverCount' => $riverCount,
    ]); ?>

    <?php if (!empty($newsWireItems)) : ?>
      <section class="home-wire-min" aria-label="Wire">
        <ul>
          <?php foreach (array_slice($newsWireItems, 0, 4) as $nw) : ?>
            <?php
              $p = (string) ($nw['path'] ?? '/');
              $href = preg_match('#^https?://#i', $p) === 1 ? $p : BASE_URL . (str_starts_with($p, '/') ? $p : '/' . $p);
            ?>
            <li><a href="<?= e($href) ?>"><?= e((string) ($nw['headline'] ?? '')) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </section>
    <?php endif; ?>

    <?php view('partials/ad_slot.php', ['slot' => 'infeed']); ?>

    <p class="home-foot-links">
      <a href="<?= e(BASE_URL) ?>/hot.php">Trending</a>
      · <a href="<?= e(BASE_URL) ?>/best.php">Weekly best</a>
      · <a href="<?= e(BASE_URL) ?>/forum.php">Boards</a>
    </p>

    <script src="<?= e(BASE_URL) ?>/assets/js/home-hero.js" defer></script>
    <script src="<?= e(BASE_URL) ?>/assets/js/home-feed.js" defer></script>
  </div>
  <?php require APP_ROOT . '/resources/views/layouts/sidebar.php'; ?>
</div>
