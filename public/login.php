<?php
declare(strict_types=1);
require dirname(__DIR__) . '/includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    AuthController::handleLogin();
}

$seo = [
    'title' => '로그인 — ' . APP_NAME,
    'description' => 'Sign in to save drafts, react to posts, and build your owner profile.',
    'canonical' => BASE_URL . '/login.php',
    'og' => [
        'og:title' => '로그인 — ' . APP_NAME,
        'og:description' => '자동차 커뮤니티 로그인',
        'og:type' => 'website',
        'og:url' => BASE_URL . '/login.php',
    ],
    'jsonLd' => null,
];
$activeNav = '';
$hideMobileDock = true;
$bodyClass = 'auth-splash auth-splash--login';
$mainClass = 'auth-main';
$authCtx = auth_landing_snapshot();
require APP_ROOT . '/resources/views/layouts/header.php';
?>
<div class="auth-split">
  <?php view('partials/auth_community_column.php', ['authCtx' => $authCtx, 'mode' => 'login']); ?>

  <div class="auth-panel-wrap">
    <div class="auth-panel auth-panel--login">
      <div class="auth-panel__glow" aria-hidden="true"></div>
      <header class="auth-panel__head">
        <p class="auth-panel__eyebrow">Welcome back</p>
        <h1 class="auth-panel__title">로그인</h1>
        <p class="auth-panel__sub">토론 이어가기 · 추천 · 알림</p>
      </header>

      <?php if ($msg = flash_get('error')) : ?><p class="flash err"><?= e($msg) ?></p><?php endif; ?>
      <?php if ($msg = flash_get('success')) : ?><p class="flash ok"><?= e($msg) ?></p><?php endif; ?>

      <form method="post" class="auth-form" autocomplete="on">
        <?= csrf_field() ?>
        <label class="auth-field">
          <span class="auth-field__l">이메일</span>
          <input type="email" name="email" required autocomplete="username" placeholder="you@email.com">
        </label>
        <label class="auth-field">
          <span class="auth-field__l">비밀번호</span>
          <input type="password" name="password" required autocomplete="current-password" placeholder="••••••••">
        </label>
        <button type="submit" class="btn auth-cta">들어가기</button>
      </form>

      <div class="auth-social" aria-label="소셜 로그인 (준비 중)">
        <span class="auth-social__label">또는</span>
        <div class="auth-social__row">
          <button type="button" class="auth-soc-btn auth-soc-btn--gg" disabled title="준비 중">Google</button>
          <button type="button" class="auth-soc-btn auth-soc-btn--ap" disabled title="준비 중">Apple</button>
          <button type="button" class="auth-soc-btn auth-soc-btn--ka" disabled title="준비 중">Kakao</button>
        </div>
        <p class="auth-social__note">소셜 연동은 곧 열립니다.</p>
      </div>

      <p class="auth-alt">처음이신가요? <a href="<?= e(BASE_URL) ?>/register.php">가입하고 바로 글쓰기</a></p>
    </div>
  </div>
</div>
<?php
require APP_ROOT . '/resources/views/layouts/footer.php';
