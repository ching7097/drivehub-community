<?php
declare(strict_types=1);
require dirname(__DIR__) . '/includes/bootstrap.php';

$slug = (string) ($_GET['c'] ?? '');
$page = max(1, (int) ($_GET['p'] ?? 1));
$perPage = 25;
$cat = $slug !== '' ? Category::findBySlug($slug) : null;

if (!$cat) {
    $seo = SeoService::forHome();
    $seo['title'] = '게시판 — ' . APP_NAME;
    $seo['description'] = 'EV·정비·유머·딜·블박·수입차 등 자동차 전문 게시판. 보배·클리앙형 밀도 UI로 주제별 스레드를 빠르게 탐색합니다.';
    $seo['canonical'] = BASE_URL . '/forum.php';
    $activeNav = 'boards';
    $sideHot = Post::listTrending(8);
    $pulseHub = community_pulse_for_board(null);
    $loreHub = community_lore_pick(4);
    $hubMedia = Post::hydrateAuthorNicknames(Post::listPublishedWithImages(16));
    $hubHotStrip = Post::hydrateAuthorNicknames(Post::listTrending(14));
    require APP_ROOT . '/resources/views/layouts/header.php';
    ?>
<div class="layout-grid layout-grid--operated">
  <div class="content forum-hub forum-hub--operated">
    <nav class="crumbs forum-crumbs" aria-label="breadcrumb">
      <a href="<?= e(BASE_URL) ?>/index.php">홈</a>
      <span class="crumbs__sep" aria-hidden="true">/</span>
      <span class="crumbs__here">게시판</span>
    </nav>

    <?php view('partials/community_pulse_strip.php', ['variant' => 'board', 'pulse' => $pulseHub]); ?>
    <?php view('partials/community_lore_rail.php', ['lines' => $loreHub]); ?>

    <div class="forum-hub-actions">
      <a class="btn primary" href="<?= e(BASE_URL) ?>/write.php">글쓰기</a>
      <a class="btn" href="<?= e(BASE_URL) ?>/hot.php">HOT</a>
      <a class="btn" href="<?= e(BASE_URL) ?>/best.php">베스트</a>
    </div>

    <section class="forum-media-scroller" aria-label="지금 뜨는 비주얼">
      <div class="forum-media-scroller__inner">
        <?php foreach ($hubMedia as $hp) : ?>
          <a class="forum-media-tile" href="<?= e(post_url((int) $hp['id'], (string) ($hp['slug'] ?? ''))) ?>">
            <img src="<?= e(post_display_thumb_url($hp)) ?>" alt="" loading="lazy" width="200" height="112">
          </a>
        <?php endforeach; ?>
      </div>
    </section>

    <section class="forum-hot-mini" aria-label="전판 급행">
      <h2 class="forum-hot-mini__h">전판 급행</h2>
      <ul class="thread-feed thread-feed--portal thread-feed--zebra forum-thread-feed">
        <?php foreach ($hubHotStrip as $hi => $p) : ?>
          <?php view('partials/home_thread_row.php', ['p' => $p, 'pill' => $hi < 3 ? 'HOT' : null, 'rank' => null, 'heatMode' => 'velocity', 'hideBoard' => false]); ?>
        <?php endforeach; ?>
      </ul>
    </section>

    <?php view('partials/ad_slot.php', ['slot' => 'infeed']); ?>

    <h2 class="forum-boards-h">판 목록</h2>
    <ul class="board-directory board-directory--hub board-directory--dense" role="list">
      <?php foreach (Category::all() as $c) : ?>
        <li>
          <a class="board-card" href="<?= e(category_url($c['slug'])) ?>">
            <span class="board-card__name"><?= e($c['name']) ?></span>
            <?php if (!empty($c['description'])) : ?>
              <span class="board-card__desc"><?= e((string) $c['description']) ?></span>
            <?php else : ?>
              <span class="board-card__desc board-card__desc--muted">스레드 모아보기</span>
            <?php endif; ?>
            <span class="board-card__meta">
              <span class="board-card__count"><?= number_format((int) $c['post_count']) ?></span>
              <span class="board-card__label">threads</span>
            </span>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
  <?php require APP_ROOT . '/resources/views/layouts/sidebar.php'; ?>
</div>
    <?php
    require APP_ROOT . '/resources/views/layouts/footer.php';
    exit;
}

$posts = Post::listByCategory((int) $cat['id'], $page, $perPage);
$boardFeedFallback = false;
if ($posts === []) {
    $posts = Post::listTrending(28);
    $boardFeedFallback = true;
}
$hasOlder = count($posts) >= $perPage;
$pulseCat = community_pulse_for_board($cat);
$loreCat = community_lore_pick(3);
$catMedia = Post::hydrateAuthorNicknames(Post::listPublishedWithImages(12));
$seo = [
    'title' => $cat['name'] . (SiteSetting::get('meta_title_suffix', '') ?? ''),
    'description' => (string) ($cat['description'] ?: SiteSetting::get('meta_description_default', '')),
    'canonical' => category_url((string) $cat['slug']) . ($page > 1 ? '&p=' . $page : ''),
    'og' => [
        'og:title' => $cat['name'],
        'og:description' => (string) ($cat['description'] ?: ''),
        'og:type' => 'website',
        'og:url' => category_url((string) $cat['slug']),
    ],
    'jsonLd' => [
        '@context' => 'https://schema.org',
        '@type' => 'CollectionPage',
        'name' => $cat['name'],
        'url' => category_url((string) $cat['slug']),
    ],
];
$activeNav = 'boards';
$sideHot = Post::listTrending(8);
require APP_ROOT . '/resources/views/layouts/header.php';
?>
<div class="layout-grid layout-grid--operated">
  <div class="content forum-category forum-category--operated">
    <nav class="crumbs forum-crumbs" aria-label="breadcrumb">
      <a href="<?= e(BASE_URL) ?>/index.php">홈</a>
      <span class="crumbs__sep" aria-hidden="true">/</span>
      <a href="<?= e(BASE_URL) ?>/forum.php">게시판</a>
      <span class="crumbs__sep" aria-hidden="true">/</span>
      <span class="crumbs__here"><?= e($cat['name']) ?></span>
    </nav>

    <?php view('partials/community_pulse_strip.php', ['variant' => 'board', 'pulse' => $pulseCat]); ?>
    <?php view('partials/community_lore_rail.php', ['lines' => $loreCat]); ?>

    <div class="forum-cat-tabs" role="tablist" aria-label="판 내 이동">
      <a class="forum-cat-tabs__a is-active" href="<?= e(category_url((string) $cat['slug'])) ?>">전체</a>
      <a class="forum-cat-tabs__a" href="<?= e(BASE_URL) ?>/hot.php">전국 HOT</a>
      <a class="forum-cat-tabs__a" href="<?= e(BASE_URL) ?>/best.php">7일 베스트</a>
    </div>

    <header class="forum-cat-head forum-cat-head--dense">
      <div class="forum-cat-head__main">
        <h1 class="page-title forum-cat-title"><?= e($cat['name']) ?></h1>
      </div>
      <div class="forum-cat-head__actions">
        <a class="btn primary" href="<?= e(BASE_URL) ?>/write.php?c=<?= e((string) $cat['slug']) ?>">글쓰기</a>
        <a class="btn" href="<?= e(BASE_URL) ?>/forum.php">다른 판</a>
      </div>
    </header>

    <section class="forum-cat-media" aria-label="이 판 비주얼">
      <div class="forum-cat-media__row">
        <?php foreach ($catMedia as $cm) : ?>
          <a class="forum-cat-media__cell" href="<?= e(post_url((int) $cm['id'], (string) ($cm['slug'] ?? ''))) ?>">
            <img src="<?= e(post_display_thumb_url($cm)) ?>" alt="" loading="lazy" width="180" height="101">
          </a>
        <?php endforeach; ?>
      </div>
    </section>

    <?php view('partials/ad_slot.php', ['slot' => 'infeed']); ?>

    <?php if ($boardFeedFallback) : ?>
      <p class="hub-fallback-note">이 판은 조용 — 전역 HOT 스레드를 대신 띄웁니다.</p>
    <?php endif; ?>
    <ul class="thread-feed thread-feed--portal thread-feed--zebra forum-thread-feed">
      <?php foreach ($posts as $p) : ?>
        <?php view('partials/home_thread_row.php', ['p' => $p, 'pill' => null, 'rank' => null, 'heatMode' => 'normal', 'hideBoard' => !$boardFeedFallback]); ?>
      <?php endforeach; ?>
    </ul>

    <nav class="pager pager--pills" aria-label="페이지">
      <?php if ($page > 1) : ?>
        <a class="pager__btn" href="<?= e(category_url((string) $cat['slug']) . '&p=' . ($page - 1)) ?>">← 최신 글</a>
      <?php else : ?>
        <span class="pager__btn pager__btn--disabled" aria-disabled="true">← 최신 글</span>
      <?php endif; ?>
      <span class="pager__pos" aria-current="page"><?= (int) $page ?>페이지</span>
      <?php if ($hasOlder) : ?>
        <a class="pager__btn" href="<?= e(category_url((string) $cat['slug']) . '&p=' . ($page + 1)) ?>">이전 글 →</a>
      <?php else : ?>
        <span class="pager__btn pager__btn--disabled" aria-disabled="true">이전 글 →</span>
      <?php endif; ?>
    </nav>
  </div>
  <?php require APP_ROOT . '/resources/views/layouts/sidebar.php'; ?>
</div>
<?php
require APP_ROOT . '/resources/views/layouts/footer.php';
