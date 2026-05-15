<?php
declare(strict_types=1);
require dirname(__DIR__) . '/includes/bootstrap.php';

$rows = home_feed_array(Post::listTrending(60));
$seo = [
    'title' => 'HOT — ' . APP_NAME,
    'description' => '지금 뜨는 자동차 스레드.',
    'canonical' => BASE_URL . '/hot.php',
    'og' => [
        'og:title' => 'HOT',
        'og:description' => '지금 뜨는 자동차 스레드',
        'og:type' => 'website',
        'og:url' => BASE_URL . '/hot.php',
    ],
    'jsonLd' => null,
];
$activeNav = 'hot';
$sideHot = array_slice($rows, 0, 10);
if ($sideHot === []) {
    $sideHot = home_feed_array(Post::listLatest(10));
}
$pulseG = community_pulse_global();
$loreH = community_lore_pick(3);
$hotGallery = Post::hydrateAuthorNicknames(Post::listPublishedWithImages(36));
require APP_ROOT . '/resources/views/layouts/header.php';
?>
<div class="layout-grid layout-grid--operated hot-page--operated">
  <div class="content forum-category forum-category--operated">
    <nav class="page-toolbar page-toolbar--dense" aria-label="빠른 이동">
      <h1 class="page-title page-title--inline">HOT</h1>
      <div class="page-toolbar__links">
        <a href="<?= e(BASE_URL) ?>/best.php">7일</a>
        <a href="<?= e(BASE_URL) ?>/forum.php">판</a>
        <a class="btn primary small" href="<?= e(BASE_URL) ?>/write.php">글쓰기</a>
      </div>
    </nav>
    <?php view('partials/community_pulse_strip.php', ['variant' => 'global', 'pulse' => $pulseG]); ?>
    <?php view('partials/community_lore_rail.php', ['lines' => $loreH]); ?>

    <section class="hot-gallery-masonry" aria-label="HOT 비주얼 갤러리">
      <header class="hot-gallery-masonry__head">
        <h2 class="hot-gallery-masonry__h">이미지로 보는 HOT</h2>
        <span class="hot-gallery-masonry__sub">Image-forward picks from trending threads.</span>
      </header>
      <div class="hot-gallery-masonry__grid">
        <?php foreach ($hotGallery as $gi => $hg) : ?>
          <?php
            $tall = ($gi % 9 === 1);
            $wide = ($gi % 11 === 4);
          ?>
          <a class="hot-gm-cell<?= $tall ? ' hot-gm-cell--tall' : '' ?><?= $wide ? ' hot-gm-cell--wide' : '' ?>"
             href="<?= e(post_url((int) $hg['id'], (string) ($hg['slug'] ?? ''))) ?>">
            <img src="<?= e(post_display_thumb_url($hg)) ?>" alt="" loading="lazy" width="320" height="180">
            <span class="hot-gm-cap">
              <span class="hot-gm-t"><?= e(mb_substr((string) ($hg['title'] ?? ''), 0, 38)) ?><?= mb_strlen((string) ($hg['title'] ?? '')) > 38 ? '…' : '' ?></span>
              <span class="hot-gm-s">▲<?= (int) ($hg['like_count'] ?? 0) ?> · <?= (int) ($hg['comment_count'] ?? 0) ?>댓</span>
            </span>
          </a>
        <?php endforeach; ?>
      </div>
    </section>

    <?php view('partials/ad_slot.php', ['slot' => 'infeed']); ?>
    <ul class="thread-feed thread-feed--portal thread-feed--zebra forum-thread-feed">
      <?php foreach ($rows as $ri => $p) : ?>
        <?php
          $cc = (int) $p['comment_count'];
          $pill = ($ri % 11 === 0 && $cc >= 24) ? 'HOT' : null;
          $hm = 'normal';
          view('partials/home_thread_row.php', ['p' => $p, 'pill' => $pill, 'rank' => null, 'heatMode' => $hm, 'hideBoard' => false, 'clean' => true]);
        ?>
      <?php endforeach; ?>
    </ul>
  </div>
  <?php require APP_ROOT . '/resources/views/layouts/sidebar.php'; ?>
</div>
<?php
require APP_ROOT . '/resources/views/layouts/footer.php';
