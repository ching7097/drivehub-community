<?php $hideMobileDock = isset($hideMobileDock) && $hideMobileDock; ?>
</main>
<footer class="site-footer">
  <div class="shell footer-grid">
    <div>
      <strong><?= e(APP_NAME) ?></strong>
      <p class="muted">실사용 후기·시세·블박·EV·정비까지 — 긴 체류·재방문을 노린 자동차 커뮤니티 UI.</p>
    </div>
    <div>
      <p class="muted"><strong>SEO 허브</strong></p>
      <p class="small"><a href="<?= e(hubs_directory_url()) ?>">브랜드·토픽 인덱스</a>
        · <a href="<?= e(hub_topic_url('dashcam-justice')) ?>">블박</a>
        · <a href="<?= e(hub_topic_url('ev-charging-wars')) ?>">EV충전</a>
        · <a href="<?= e(hub_brand_url('bmw')) ?>">BMW</a>
        · <a href="<?= e(hub_brand_url('tesla')) ?>">테슬라</a>
      </p>
    </div>
    <div>
      <a href="<?= e(BASE_URL) ?>/index.php">홈</a>
      ·
      <a href="<?= e(BASE_URL) ?>/forum.php">게시판</a>
      ·
      <a href="<?= e(BASE_URL) ?>/search.php">검색</a>
    </div>
  </div>
</footer>
<div class="ad-anchor-mobile" role="complementary" aria-label="모바일 하단 광고">
  <?php view('partials/ad_slot.php', ['slot' => 'mobile_footer']); ?>
</div>
<?php $ga = SiteSetting::get('ga_id', ''); ?>
<?php if ($ga) : ?>
<script async src="https://www.googletagmanager.com/gtag/js?id=<?= e($ga) ?>"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', '<?= e($ga) ?>');
</script>
<?php endif; ?>
<script src="<?= e(BASE_URL) ?>/assets/js/app.js" defer></script>
<?php
$ac = SiteSetting::get('adsense_client', '');
if ($ac) :
?>
<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=<?= e($ac) ?>" crossorigin="anonymous"></script>
<?php endif; ?>
<?php if (!$hideMobileDock) : ?>
<?php
$__bn = basename((string) ($_SERVER['SCRIPT_NAME'] ?? ''));
$u = current_user();
?>
<nav class="mobile-dock" aria-label="모바일 하단 메뉴">
  <a class="mobile-dock__item<?= $__bn === 'index.php' ? ' is-active' : '' ?>" href="<?= e(BASE_URL) ?>/index.php">
    <span class="mobile-dock__ic" aria-hidden="true">⌂</span>
    <span>Home</span>
  </a>
  <a class="mobile-dock__item<?= $__bn === 'forum.php' ? ' is-active' : '' ?>" href="<?= e(BASE_URL) ?>/forum.php">
    <span class="mobile-dock__ic" aria-hidden="true">▦</span>
    <span>Boards</span>
  </a>
  <a class="mobile-dock__item<?= $__bn === 'write.php' ? ' is-active' : '' ?>" href="<?= e(BASE_URL) ?>/write.php">
    <span class="mobile-dock__ic" aria-hidden="true">✎</span>
    <span>Write</span>
  </a>
  <a class="mobile-dock__item<?= $__bn === 'hot.php' ? ' is-active' : '' ?>" href="<?= e(BASE_URL) ?>/hot.php">
    <span class="mobile-dock__ic" aria-hidden="true">◆</span>
    <span>Alerts</span>
  </a>
  <a class="mobile-dock__item<?= ($__bn === 'profile.php' || $__bn === 'login.php') ? ' is-active' : '' ?>" href="<?= e($u ? BASE_URL . '/profile.php' : BASE_URL . '/login.php') ?>">
    <span class="mobile-dock__ic" aria-hidden="true">◎</span>
    <span>Profile</span>
  </a>
</nav>
<a class="fab-write" href="<?= e(BASE_URL) ?>/write.php" aria-label="새 글 작성">＋</a>
<?php endif; ?>
</body>
</html>
