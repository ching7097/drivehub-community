<?php
declare(strict_types=1);
require dirname(__DIR__) . '/includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    AuthController::handleRegister();
}

$seo = [
    'title' => '가입 — ' . APP_NAME,
    'description' => 'Create a nickname and start posting owner reviews, road trips, and maintenance logs.',
    'canonical' => BASE_URL . '/register.php',
    'og' => [
        'og:title' => '가입 — ' . APP_NAME,
        'og:description' => '자동차 커뮤니티 회원가입',
        'og:type' => 'website',
        'og:url' => BASE_URL . '/register.php',
    ],
    'jsonLd' => null,
];
$activeNav = '';
$hideMobileDock = true;
$bodyClass = 'auth-splash auth-splash--register';
$mainClass = 'auth-main';
$authCtx = auth_landing_snapshot();
require APP_ROOT . '/resources/views/layouts/header.php';
?>
<div class="auth-split">
  <?php view('partials/auth_community_column.php', ['authCtx' => $authCtx, 'mode' => 'register']); ?>

  <div class="auth-panel-wrap">
    <div class="auth-panel auth-panel--register" data-auth-register>
      <div class="auth-panel__glow auth-panel__glow--wide" aria-hidden="true"></div>
      <header class="auth-panel__head">
        <p class="auth-panel__eyebrow">Join DriveHub</p>
        <h1 class="auth-panel__title"><?= e(APP_NAME) ?> 가입</h1>
        <p class="auth-panel__sub">Pick a nickname and optional interests — your garage journal starts here.</p>
      </header>

      <div class="auth-preview" aria-live="polite">
        <div class="auth-preview__avatar" data-auth-avatar aria-hidden="true">?</div>
        <div class="auth-preview__meta">
          <span class="auth-preview__nick" data-auth-nick-preview>닉네임 미리보기</span>
          <span class="auth-preview__tag">신규 · 레벨 1</span>
        </div>
      </div>

      <p class="auth-interest-label">관심 레인 <span class="auth-interest-hint">(UI만 · 저장 안 함)</span></p>
      <div class="auth-interest-grid" role="group" aria-label="관심 주제">
        <?php
        $tags = ['EV·충전', 'BMW·수입', '블박·사고', '튜닝·정비', '중고·시세', '유머·밈'];
        foreach ($tags as $tg) :
            ?>
          <button type="button" class="auth-interest-pill"><?= e($tg) ?></button>
        <?php endforeach; ?>
      </div>

      <?php if ($msg = flash_get('error')) : ?><p class="flash err"><?= e($msg) ?></p><?php endif; ?>

      <form method="post" class="auth-form" autocomplete="on">
        <?= csrf_field() ?>
        <label class="auth-field">
          <span class="auth-field__l">이메일</span>
          <input type="email" name="email" required autocomplete="email" placeholder="you@email.com">
        </label>
        <label class="auth-field">
          <span class="auth-field__l">닉네임</span>
          <input type="text" name="nickname" required maxlength="64" minlength="2" autocomplete="nickname" data-auth-nick-input placeholder="예: 한강G80">
        </label>
        <label class="auth-field">
          <span class="auth-field__l">비밀번호</span>
          <input type="password" name="password" required minlength="8" autocomplete="new-password" placeholder="8자 이상">
        </label>
        <label class="auth-field">
          <span class="auth-field__l">비밀번호 확인</span>
          <input type="password" name="password_confirm" required minlength="8" autocomplete="new-password" placeholder="한 번 더">
        </label>
        <button type="submit" class="btn auth-cta">Create account</button>
      </form>

      <div class="auth-social" aria-label="소셜 가입 (준비 중)">
        <span class="auth-social__label">또는</span>
        <div class="auth-social__row">
          <button type="button" class="auth-soc-btn auth-soc-btn--gg" disabled title="준비 중">Google</button>
          <button type="button" class="auth-soc-btn auth-soc-btn--ap" disabled title="준비 중">Apple</button>
          <button type="button" class="auth-soc-btn auth-soc-btn--ka" disabled title="준비 중">Kakao</button>
        </div>
        <p class="auth-social__note">가입 후에도 동일 이메일로 소셜을 연결할 수 있게 준비 중입니다.</p>
      </div>

      <p class="auth-alt">이미 계정이 있나요? <a href="<?= e(BASE_URL) ?>/login.php">로그인</a></p>
    </div>
  </div>
</div>
<?php
require APP_ROOT . '/resources/views/layouts/footer.php';
