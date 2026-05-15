<?php
declare(strict_types=1);
require dirname(__DIR__) . '/includes/bootstrap.php';
require_login();

$me = current_user();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $nick = trim((string) ($_POST['nickname'] ?? ''));
    if (!User::updateNickname((int) $me['id'], $nick)) {
        flash_set('error', 'Nickname invalid or already taken.');
    } else {
        flash_set('success', 'Profile updated.');
        $me = current_user();
    }
    redirect(BASE_URL . '/profile.php');
}

$st = db()->prepare("SELECT COUNT(*) c FROM posts WHERE user_id = ? AND status = 'published'");
$st->execute([(int) $me['id']]);
$postCount = (int) $st->fetch()['c'];

$st2 = db()->prepare('SELECT COUNT(*) c FROM comments WHERE user_id = ? AND status = \'visible\'');
$st2->execute([(int) $me['id']]);
$commentCount = (int) $st2->fetch()['c'];

$full = User::find((int) $me['id']) ?? $me;
$me = array_merge($me, $full);

$rp = db()->prepare(
    "SELECT p.*, c.slug AS category_slug, c.name AS category_name
     FROM posts p
     JOIN categories c ON c.id = p.category_id
     WHERE p.user_id = ? AND p.status = 'published'
     ORDER BY p.last_activity_at DESC
     LIMIT 12"
);
$rp->execute([(int) $me['id']]);
$recentPosts = Post::hydrateAuthorNicknames($rp->fetchAll() ?: []);

$rc = db()->prepare(
    "SELECT c.*, p.title AS post_title, p.slug AS post_slug, p.id AS post_id
     FROM comments c
     INNER JOIN posts p ON p.id = c.post_id AND p.status = 'published'
     WHERE c.user_id = ? AND c.status = 'visible'
     ORDER BY c.created_at DESC
     LIMIT 16"
);
$rc->execute([(int) $me['id']]);
$recentComments = $rc->fetchAll() ?: [];

$br = db()->prepare(
    "SELECT vehicle_brand, COUNT(*) AS n
     FROM posts
     WHERE user_id = ? AND vehicle_brand IS NOT NULL AND TRIM(vehicle_brand) <> ''
     GROUP BY vehicle_brand
     ORDER BY n DESC
     LIMIT 6"
);
$br->execute([(int) $me['id']]);
$brandRows = $br->fetchAll() ?: [];

$pulseG = community_pulse_global();

$seo = [
    'title' => ($me['nickname'] ?? '멤버') . ' — 프로필 — ' . APP_NAME,
    'description' => (string) ($me['nickname'] ?? 'Member') . '님의 활동·글·댓글 — ' . APP_NAME,
    'canonical' => BASE_URL . '/profile.php',
    'og' => ['og:title' => 'Profile', 'og:url' => BASE_URL . '/profile.php', 'og:type' => 'profile', 'og:description' => ''],
    'jsonLd' => null,
];
$activeNav = '';
$sideHot = Post::listTrending(8);
require APP_ROOT . '/resources/views/layouts/header.php';
?>
<div class="layout-grid layout-grid--operated">
  <div class="content forum-category forum-category--operated">
    <?php if ($msg = flash_get('error')) : ?><p class="flash err"><?= e($msg) ?></p><?php endif; ?>
    <?php if ($msg = flash_get('success')) : ?><p class="flash ok"><?= e($msg) ?></p><?php endif; ?>

    <?php view('partials/community_lore_rail.php', ['lines' => community_lore_pick(2)]); ?>

    <?php view('partials/profile_operated.php', [
        'me' => $me,
        'recentPosts' => $recentPosts,
        'recentComments' => $recentComments,
        'brandRows' => $brandRows,
        'pulseG' => $pulseG,
        'postCount' => $postCount,
        'commentCount' => $commentCount,
    ]); ?>

    <form method="post" class="panel profile-nick-form">
      <?= csrf_field() ?>
      <label>닉네임 변경
        <input name="nickname" value="<?= e((string) $me['nickname']) ?>" required maxlength="64">
      </label>
      <button type="submit" class="btn primary">저장</button>
      <p class="muted small">이메일: <?= e((string) $me['email']) ?></p>
    </form>
  </div>
  <?php require APP_ROOT . '/resources/views/layouts/sidebar.php'; ?>
</div>
<?php
require APP_ROOT . '/resources/views/layouts/footer.php';
