<?php
declare(strict_types=1);
require dirname(__DIR__) . '/includes/bootstrap.php';

$slug = strtolower(trim((string) ($_GET['b'] ?? '')));
$hubs = media_hubs_config();
$cfg = $hubs['brands'][$slug] ?? null;
if ($cfg === null) {
    http_response_code(404);
    exit('Brand hub not found.');
}

$page = max(1, (int) ($_GET['p'] ?? 1));
$perPage = 28;
$posts = Post::listForBrandHub($cfg, $page, $perPage);
$hubFallback = false;
if ($posts === []) {
    $posts = Post::listTrending(26);
    $hubFallback = true;
}
$hasOlder = count($posts) >= $perPage;

$canonical = hub_brand_url($slug) . ($page > 1 ? '&p=' . $page : '');
$seo = SeoService::forHub(
    (string) $cfg['seo_title'],
    (string) $cfg['seo_description'],
    $canonical,
    (string) $cfg['label']
);
$activeNav = '';
$sideHot = Post::listTrending(8);
if ($sideHot === []) {
    $sideHot = Post::listLatest(8);
}
require APP_ROOT . '/resources/views/layouts/header.php';
?>
<div class="layout-grid">
  <div class="content forum-category hub-page hub-page--brand">
    <nav class="crumbs forum-crumbs" aria-label="breadcrumb">
      <a href="<?= e(BASE_URL) ?>/index.php">홈</a>
      <span class="crumbs__sep" aria-hidden="true">/</span>
      <a href="<?= e(hubs_directory_url()) ?>">허브</a>
      <span class="crumbs__sep" aria-hidden="true">/</span>
      <span class="crumbs__here"><?= e((string) $cfg['label']) ?></span>
    </nav>

    <header class="hub-hero">
      <p class="hub-kicker">Brand hub · SEO silo</p>
      <h1 class="page-title"><?= e((string) $cfg['label']) ?> 스레드 레일</h1>
      <p class="lede hub-intro"><?= e((string) $cfg['intro']) ?></p>
      <div class="hub-inline-nav" aria-label="토픽 허브로 이동">
        <?php foreach (array_slice(array_keys($hubs['topics']), 0, 6) as $ts) : ?>
          <a class="hub-chip" href="<?= e(hub_topic_url((string) $ts)) ?>"><?= e((string) ($hubs['topics'][$ts]['label'] ?? $ts)) ?></a>
        <?php endforeach; ?>
      </div>
    </header>

    <?php view('partials/ad_slot.php', ['slot' => 'infeed']); ?>

    <?php if ($hubFallback) : ?>
      <p class="hub-fallback-note">브랜드 매칭 글이 적어 전역 HOT을 섞었습니다.</p>
    <?php endif; ?>
    <h2 class="hub-h2">HOT &amp; 최근 활동 스레드</h2>
    <ul class="thread-feed thread-feed--portal thread-feed--zebra forum-thread-feed">
      <?php foreach ($posts as $p) : ?>
        <?php view('partials/home_thread_row.php', ['p' => $p, 'pill' => null, 'rank' => null, 'heatMode' => 'long', 'hideBoard' => false]); ?>
      <?php endforeach; ?>
    </ul>

    <nav class="pager pager--pills" aria-label="페이지">
      <?php if ($page > 1) : ?>
        <a class="pager__btn" href="<?= e(hub_brand_url($slug) . '&p=' . ($page - 1)) ?>">← 이전</a>
      <?php else : ?>
        <span class="pager__btn pager__btn--disabled" aria-disabled="true">← 이전</span>
      <?php endif; ?>
      <span class="pager__pos"><?= (int) $page ?>페이지</span>
      <?php if ($hasOlder) : ?>
        <a class="pager__btn" href="<?= e(hub_brand_url($slug) . '&p=' . ($page + 1)) ?>">다음 →</a>
      <?php else : ?>
        <span class="pager__btn pager__btn--disabled" aria-disabled="true">다음 →</span>
      <?php endif; ?>
    </nav>
  </div>
  <?php require APP_ROOT . '/resources/views/layouts/sidebar.php'; ?>
</div>
<?php
require APP_ROOT . '/resources/views/layouts/footer.php';
