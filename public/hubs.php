<?php
declare(strict_types=1);
require dirname(__DIR__) . '/includes/bootstrap.php';

/**
 * Short excerpt for hub directory cards.
 */
function clip_hub_excerpt(string $s, int $len): string
{
    $s = trim(preg_replace('/\s+/', ' ', $s) ?? '');
    if (function_exists('mb_strlen') && function_exists('mb_substr') && mb_strlen($s) > $len) {
        return rtrim(mb_substr($s, 0, $len - 1)) . '…';
    }
    if (strlen($s) > $len) {
        return rtrim(substr($s, 0, $len - 1)) . '…';
    }
    return $s;
}

$hubs = media_hubs_config();
$seo = SeoService::forHub(
    '자동차 SEO 허브 — 브랜드·토픽 실금',
    'BMW·벤츠·테슬라·국산 브랜드별 스레드와 블박·EV·중고·보험 등 검색 의도별 토픽 허브. 내부 링크로 체류·크롤링을 늘리는 미디어+커뮤니티 구조.',
    hubs_directory_url(),
    'DriveHub hubs'
);
$activeNav = 'hubs';
$sideHot = Post::listTrending(8);
if ($sideHot === []) {
    $sideHot = Post::listLatest(8);
}
require APP_ROOT . '/resources/views/layouts/header.php';
?>
<div class="layout-grid">
  <div class="content forum-hub hub-directory-page">
    <nav class="crumbs forum-crumbs" aria-label="breadcrumb">
      <a href="<?= e(BASE_URL) ?>/index.php">홈</a>
      <span class="crumbs__sep" aria-hidden="true">/</span>
      <span class="crumbs__here">SEO 허브</span>
    </nav>

    <header class="forum-hub-hero hub-directory-hero">
      <div class="forum-hub-hero__text">
        <p class="forum-hub-kicker">Media + community · scalable silos</p>
        <h1 class="forum-hub-title">브랜드 &amp; 토픽 허브</h1>
        <p class="forum-hub-lede">스레드가 본문입니다. 각 허브는 <strong>CollectionPage JSON-LD</strong>·캐노니컬·내부 링크로 검색 트래픽을 받도록 설계했습니다.</p>
      </div>
    </header>

    <section class="hub-dir-section" aria-labelledby="hub-brands-h">
      <h2 id="hub-brands-h" class="hub-dir-h2">Brand hubs</h2>
      <p class="hub-dir-lede">vehicle_brand + 제목 토큰으로 글을 끌어읍니다.</p>
      <ul class="board-directory board-directory--hub">
        <?php foreach ($hubs['brands'] as $bslug => $b) : ?>
          <li>
            <a class="board-card" href="<?= e(hub_brand_url((string) $bslug)) ?>">
              <span class="board-card__name"><?= e((string) ($b['label'] ?? $bslug)) ?></span>
              <span class="board-card__desc"><?= e(clip_hub_excerpt((string) ($b['seo_description'] ?? ''), 120)) ?></span>
              <span class="board-card__meta"><span class="board-card__label">brand hub</span></span>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    </section>

    <section class="hub-dir-section" aria-labelledby="hub-topics-h">
      <h2 id="hub-topics-h" class="hub-dir-h2">검색 의도 · 토픽 실금</h2>
      <p class="hub-dir-lede">여러 게시판을 한 검색 의도로 묶어 롱테일 SEO를 받습니다.</p>
      <ul class="board-directory board-directory--hub">
        <?php foreach ($hubs['topics'] as $tslug => $t) : ?>
          <li>
            <a class="board-card" href="<?= e(hub_topic_url((string) $tslug)) ?>">
              <span class="board-card__name"><?= e((string) ($t['label'] ?? $tslug)) ?></span>
              <span class="board-card__desc"><?= e(clip_hub_excerpt((string) ($t['seo_description'] ?? ''), 120)) ?></span>
              <span class="board-card__meta"><span class="board-card__label">topic hub</span></span>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    </section>
  </div>
  <?php require APP_ROOT . '/resources/views/layouts/sidebar.php'; ?>
</div>
<?php
require APP_ROOT . '/resources/views/layouts/footer.php';
