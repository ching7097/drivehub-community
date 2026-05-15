<?php
/** @var list<array<string,mixed>> $trendingPosts */
$trendingPosts = $trendingPosts ?? [];
if ($trendingPosts === []) {
    return;
}
?>
<section class="home-trending-premium" aria-labelledby="trending-now-h">
  <header class="home-trending-premium__head">
    <h2 id="trending-now-h" class="home-trending-premium__title">Trending now</h2>
    <a class="home-trending-premium__more" href="<?= e(BASE_URL) ?>/hot.php">전체 보기</a>
  </header>
  <div class="home-trending-premium__track">
    <?php foreach ($trendingPosts as $tp) : ?>
      <a class="home-trend-card" href="<?= e(post_url((int) $tp['id'], (string) ($tp['slug'] ?? ''))) ?>">
        <span class="home-trend-card__thumb">
          <img src="<?= e(post_display_thumb_url($tp)) ?>" alt="" loading="lazy" width="400" height="225">
        </span>
        <span class="home-trend-card__body">
          <span class="home-trend-card__cat"><?= e((string) ($tp['category_name'] ?? '')) ?></span>
          <span class="home-trend-card__title"><?= e(mb_substr((string) ($tp['title'] ?? ''), 0, 72)) ?><?= mb_strlen((string) ($tp['title'] ?? '')) > 72 ? '…' : '' ?></span>
          <span class="home-trend-card__meta"><?= number_format((int) ($tp['comment_count'] ?? 0)) ?> comments · <?= number_format((int) ($tp['view_count'] ?? 0)) ?> views</span>
        </span>
      </a>
    <?php endforeach; ?>
  </div>
</section>
