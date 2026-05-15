<?php
/** @var array $sideHot */
/** @var array|null $liveActivity */
$hotList = $sideHot ?? Post::listTrending(8);
if ($hotList === []) {
    $hotList = Post::listLatest(8);
}
$liveLines = $liveActivity ?? Comment::livePulse(8, $hotList);
$heroShot = $hotList[0] ?? null;
?>
<aside class="sidebar sidebar--premium" aria-label="Sidebar">
  <section class="panel panel--sidebar-live">
    <h3 class="sidebar-h">Live comments</h3>
    <ul class="live-lines live-lines--compact">
      <?php foreach (array_slice($liveLines, 0, 5) as $row) : ?>
        <?php
          $who = !empty($row['is_anonymous']) ? 'Member' : (string) $row['author_nickname'];
          $snippet = mb_substr(preg_replace('/\s+/', ' ', strip_tags((string) $row['content'])) ?? '', 0, 64);
          if (mb_strlen((string) $row['content']) > 64) {
              $snippet .= '…';
          }
          $ov = isset($row['href_override']) && is_string($row['href_override']) && $row['href_override'] !== ''
            ? (string) $row['href_override']
            : null;
          if ($ov !== null) {
              $href = $ov;
          } else {
              $base = post_url((int) $row['post_id'], (string) $row['post_slug']);
              $href = !empty($row['synthetic']) || (int) ($row['id'] ?? 0) < 1
                ? $base
                : $base . '#c' . (int) $row['id'];
          }
        ?>
        <li class="live-line">
          <a class="live-line__link" href="<?= e($href) ?>">
            <span class="live-line__main">
              <span class="live-line__head">
                <span class="live-line__who"><?= e($who) ?></span>
                <span class="live-line__on"> · <?= e((string) $row['post_title']) ?></span>
              </span>
              <span class="live-line__snippet"><?= e($snippet) ?></span>
            </span>
            <span class="live-line__time"><?= e(relative_time((string) $row['created_at'])) ?></span>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
  </section>

  <section class="panel panel--sidebar-brands">
    <h3 class="sidebar-h">Trending brands</h3>
    <div class="sidebar-brand-chips">
      <a href="<?= e(hub_brand_url('bmw')) ?>">BMW</a>
      <a href="<?= e(hub_brand_url('mercedes-benz')) ?>">Mercedes</a>
      <a href="<?= e(hub_brand_url('porsche')) ?>">Porsche</a>
      <a href="<?= e(hub_brand_url('tesla')) ?>">Tesla</a>
      <a href="<?= e(hub_brand_url('genesis')) ?>">Genesis</a>
      <a href="<?= e(hub_brand_url('hyundai')) ?>">Hyundai</a>
      <a href="<?= e(hub_brand_url('kia')) ?>">Kia</a>
    </div>
  </section>

  <?php if (is_array($heroShot) && $heroShot !== []) : ?>
    <section class="panel panel--sidebar-hero-shot" aria-label="Highlight">
      <h3 class="sidebar-h">Photo of the moment</h3>
      <a class="sidebar-hero-shot" href="<?= e(post_url((int) $heroShot['id'], (string) ($heroShot['slug'] ?? ''))) ?>">
        <img src="<?= e(post_display_thumb_url($heroShot)) ?>" alt="" loading="lazy" width="360" height="202">
        <span class="sidebar-hero-shot__cap"><?= e(mb_substr((string) ($heroShot['title'] ?? ''), 0, 72)) ?><?= mb_strlen((string) ($heroShot['title'] ?? '')) > 72 ? '…' : '' ?></span>
      </a>
    </section>
  <?php endif; ?>

  <?php view('partials/ad_slot.php', ['slot' => 'sidebar']); ?>

  <section class="panel panel--sidebar-cta">
    <a class="btn primary" href="<?= e(BASE_URL) ?>/write.php">Write a post</a>
  </section>
</aside>
