<?php
/** @var list<array<string,mixed>> $feedCardRows */
$feedCardRows = $feedCardRows ?? [];
if ($feedCardRows === []) {
    return;
}
?>
<section class="home-feed-cards" aria-label="포털 카드 피드">
  <header class="home-feed-cards__head">
    <h2 class="home-feed-cards__title">Visual picks</h2>
    <span class="home-feed-cards__hint">Thumbnail · board · owner · engagement</span>
  </header>
  <div class="home-feed-cards__grid">
    <?php foreach ($feedCardRows as $ci => $p) : ?>
      <?php
        $cc = (int) ($p['comment_count'] ?? 0);
        $hot = $cc >= 36 || (float) ($p['hot_score'] ?? 0) >= 55;
        $nickRaw = (string) ($p['author_nickname'] ?? '');
        $nick = !empty($p['is_anonymous']) ? '익명' : ($nickRaw !== '' ? $nickRaw : '오너');
        $t = relative_time((string) ($p['last_activity_at'] ?? $p['created_at'] ?? ''));
        ?>
      <a class="home-fcard" href="<?= e(post_url((int) $p['id'], (string) ($p['slug'] ?? ''))) ?>">
        <span class="home-fcard__thumb">
          <img src="<?= e(post_display_thumb_url($p)) ?>" alt="" loading="lazy" width="400" height="225">
          <?php if ($hot) : ?>
            <span class="home-fcard__hot">HOT</span>
          <?php endif; ?>
        </span>
        <span class="home-fcard__board"><?= e((string) ($p['category_name'] ?? '')) ?></span>
        <span class="home-fcard__title"><?= e((string) ($p['title'] ?? '')) ?></span>
        <span class="home-fcard__meta">
          <span class="home-fcard__nick"><?= e($nick) ?></span>
          <span>· <?= e($t !== '' ? $t : '방금') ?></span>
        </span>
        <span class="home-fcard__stats">
          <span>댓 <?= number_format($cc) ?></span>
          <span>조회 <?= number_format((int) ($p['view_count'] ?? 0)) ?></span>
          <span>↑ <?= number_format((int) ($p['like_count'] ?? 0)) ?></span>
        </span>
      </a>
    <?php endforeach; ?>
  </div>
</section>
