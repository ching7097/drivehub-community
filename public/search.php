<?php
declare(strict_types=1);
require dirname(__DIR__) . '/includes/bootstrap.php';

$q = trim((string) ($_GET['q'] ?? ''));
$page = max(1, (int) ($_GET['p'] ?? 1));

$results = [];
if ($q !== '') {
    try {
        $results = Post::search($q, $page, 25);
    } catch (Throwable $e) {
        $results = [];
    }
    if (!$results) {
        $results = Post::searchFallback($q, $page, 25);
    }
    $results = Post::hydrateAuthorNicknames($results);
}

$pulseG = community_pulse_global();
$loreS = community_lore_pick(3);

$seo = [
    'title' => ($q !== '' ? 'Search: ' . $q . ' — ' : 'Search — ') . APP_NAME,
    'description' => 'Search maintenance threads, EV discussions, scams, and reviews.',
    'canonical' => BASE_URL . '/search.php' . ($q !== '' ? ('?q=' . rawurlencode($q)) : ''),
    'og' => [
        'og:title' => 'Search',
        'og:description' => 'Find threads',
        'og:type' => 'website',
        'og:url' => BASE_URL . '/search.php',
    ],
    'jsonLd' => null,
];

$activeNav = '';
$sideHot = Post::listTrending(8);
require APP_ROOT . '/resources/views/layouts/header.php';
?>
<div class="layout-grid layout-grid--operated">
  <div class="content forum-category forum-category--operated">
    <h1 class="page-title">검색</h1>
    <?php view('partials/community_pulse_strip.php', ['variant' => 'global', 'pulse' => $pulseG]); ?>
    <?php view('partials/community_lore_rail.php', ['lines' => $loreS]); ?>
    <form method="get" class="panel search-again search-again--dense">
      <label class="sr-only" for="q">검색어</label>
      <input id="q" type="search" name="q" value="<?= e($q) ?>" placeholder="예: 블박 과실, 급속 뺏김, 중고 사기…">
      <button type="submit">검색</button>
    </form>
    <?php if ($q === '') : ?>
      <p class="muted search-hint">키워드만 넣어도 판 전체가 뒤집힙니다. 브랜드·딜·보험·정비까지 다 잡힙니다.</p>
    <?php else : ?>
      <ul class="thread-feed thread-feed--portal thread-feed--zebra forum-thread-feed">
        <?php foreach ($results as $si => $p) : ?>
          <?php
            view('partials/home_thread_row.php', [
                'p' => $p,
                'pill' => $si < 2 ? '검색' : null,
                'rank' => null,
                'heatMode' => 'tight',
                'hideBoard' => false,
            ]);
          ?>
        <?php endforeach; ?>
      </ul>
      <p class="pager">
        <a href="<?= e(BASE_URL . '/search.php?q=' . rawurlencode($q) . '&p=' . ($page + 1)) ?>">더 보기 →</a>
      </p>
    <?php endif; ?>
  </div>
  <?php require APP_ROOT . '/resources/views/layouts/sidebar.php'; ?>
</div>
<?php
require APP_ROOT . '/resources/views/layouts/footer.php';
