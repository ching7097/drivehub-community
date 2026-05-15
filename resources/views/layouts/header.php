<?php
/** @var array $seo */
/** @var string $activeNav */
/** @var string $bodyClass optional extra body classes */
/** @var string $mainClass optional main#wrapper classes (default shell layout) */
if (!isset($activeNav)) {
    $activeNav = '';
}
$bodyClass = isset($bodyClass) ? trim((string) $bodyClass) : '';
$mainClass = isset($mainClass) ? trim((string) $mainClass) : 'shell layout';
$u = current_user();
?><!DOCTYPE html>
<html lang="ko">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
<?php SeoService::renderHead($seo); ?>
  <link rel="stylesheet" href="<?= e(BASE_URL) ?>/assets/css/app.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+KR:wght@400;500;700;800&family=DM+Sans:ital,wght@0,400;0,600;0,700;1,400&display=swap" rel="stylesheet">
</head>
<body<?= $bodyClass !== '' ? ' class="' . e($bodyClass) . '"' : '' ?>>
<a class="skip-link" href="#main">본문으로</a>
<header class="site-header">
  <div class="shell header-inner">
    <a class="brand" href="<?= e(BASE_URL) ?>/index.php"><span class="brand__mark"><?= e(APP_NAME) ?></span></a>
    <form class="header-search" method="get" action="<?= e(BASE_URL) ?>/search.php" role="search">
      <input type="search" name="q" placeholder="제목·키워드 검색 (예: 아이오닉, 브레이크, 블박)" value="<?= e($_GET['q'] ?? '') ?>">
      <button type="submit">검색</button>
    </form>
    <nav class="header-nav" aria-label="메인 메뉴">
      <a href="<?= e(BASE_URL) ?>/index.php" class="<?= ($activeNav ?? '') === 'home' ? 'active' : '' ?>">홈</a>
      <a href="<?= e(BASE_URL) ?>/forum.php" class="<?= ($activeNav ?? '') === 'boards' ? 'active' : '' ?>">게시판</a>
      <a href="<?= e(hubs_directory_url()) ?>" class="<?= ($activeNav ?? '') === 'hubs' ? 'active' : '' ?>">허브</a>
      <a href="<?= e(BASE_URL) ?>/hot.php" class="<?= ($activeNav ?? '') === 'hot' ? 'active' : '' ?>">핫</a>
      <a href="<?= e(BASE_URL) ?>/best.php" class="<?= ($activeNav ?? '') === 'best' ? 'active' : '' ?>">베스트</a>
      <a href="<?= e(BASE_URL) ?>/write.php" class="<?= ($activeNav ?? '') === 'write' ? 'active' : '' ?>">글쓰기</a>
      <?php if ($u) : ?>
        <a href="<?= e(BASE_URL) ?>/profile.php"><?= e($u['nickname']) ?></a>
        <a href="<?= e(BASE_URL) ?>/logout.php">로그아웃</a>
      <?php else : ?>
        <a href="<?= e(BASE_URL) ?>/login.php">로그인</a>
        <a href="<?= e(BASE_URL) ?>/register.php" class="btn small">가입</a>
      <?php endif; ?>
    </nav>
  </div>
  <div class="shell subnav-wrap" aria-label="게시판">
    <ul class="board-strip">
      <?php foreach (Category::all() as $c) : ?>
        <li><a href="<?= e(category_url($c['slug'])) ?>"><?= e($c['name']) ?></a></li>
      <?php endforeach; ?>
    </ul>
  </div>
  <?php view('partials/ad_slot.php', ['slot' => 'header']); ?>
</header>
<main id="main" class="<?= e($mainClass) ?>">
