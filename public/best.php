<?php
declare(strict_types=1);
require dirname(__DIR__) . '/includes/bootstrap.php';

$st = db()->prepare(
    "SELECT p.*, c.slug AS category_slug, c.name AS category_name
     FROM posts p
     JOIN categories c ON c.id = p.category_id
     WHERE p.status = 'published'
       AND p.created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
     ORDER BY p.hot_score DESC, p.comment_count DESC
     LIMIT 60"
);
$st->execute();
$rows = home_feed_array($st->fetchAll());
if ($rows === []) {
    $rows = home_feed_array(Post::listTrending(50));
}
$rows = Post::hydrateAuthorNicknames($rows);
$pulseG = community_pulse_global();
$loreB = community_lore_pick(3);
$bestMedia = array_slice($rows, 0, 10);

$seo = [
    'title' => '7일 베스트 — ' . APP_NAME,
    'description' => '최근 7일 붙은 글 중 지금 반응 큰 스레드.',
    'canonical' => BASE_URL . '/best.php',
    'og' => [
        'og:title' => '7일 베스트',
        'og:description' => '최근 7일 인기 스레드',
        'og:type' => 'website',
        'og:url' => BASE_URL . '/best.php',
    ],
    'jsonLd' => null,
];
$activeNav = 'best';
$sideHot = home_feed_array(Post::listTrending(10));
require APP_ROOT . '/resources/views/layouts/header.php';
?>
<div class="layout-grid layout-grid--operated">
  <div class="content forum-category forum-category--operated">
    <nav class="page-toolbar page-toolbar--dense" aria-label="빠른 이동">
      <h1 class="page-title page-title--inline">7일 베스트</h1>
      <div class="page-toolbar__links">
        <a href="<?= e(BASE_URL) ?>/hot.php">HOT</a>
        <a href="<?= e(BASE_URL) ?>/forum.php">판</a>
        <a class="btn primary small" href="<?= e(BASE_URL) ?>/write.php">글쓰기</a>
      </div>
    </nav>
    <?php view('partials/community_pulse_strip.php', ['variant' => 'global', 'pulse' => $pulseG]); ?>
    <?php view('partials/community_lore_rail.php', ['lines' => $loreB]); ?>
    <section class="forum-cat-media forum-cat-media--best" aria-label="주간 비주얼">
      <div class="forum-cat-media__row">
        <?php foreach ($bestMedia as $bm) : ?>
          <a class="forum-cat-media__cell" href="<?= e(post_url((int) $bm['id'], (string) ($bm['slug'] ?? ''))) ?>">
            <img src="<?= e(post_display_thumb_url($bm)) ?>" alt="" loading="lazy" width="180" height="101">
          </a>
        <?php endforeach; ?>
      </div>
    </section>
    <?php view('partials/ad_slot.php', ['slot' => 'infeed']); ?>
    <ul class="thread-feed thread-feed--portal thread-feed--zebra forum-thread-feed">
      <?php foreach ($rows as $ri => $p) : ?>
        <?php
          $cc = (int) $p['comment_count'];
          $pill = ($ri % 10 === 2) ? '주간' : (($cc >= 28) ? 'HOT' : null);
          $hm = $cc >= 36 ? 'long' : 'normal';
          view('partials/home_thread_row.php', ['p' => $p, 'pill' => $pill, 'rank' => null, 'heatMode' => $hm, 'hideBoard' => false]);
        ?>
      <?php endforeach; ?>
    </ul>
  </div>
  <?php require APP_ROOT . '/resources/views/layouts/sidebar.php'; ?>
</div>
<?php
require APP_ROOT . '/resources/views/layouts/footer.php';
