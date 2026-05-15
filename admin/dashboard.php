<?php
declare(strict_types=1);
require dirname(__DIR__) . '/includes/bootstrap.php';
require_admin();

$nowUsers = (int) db()->query("SELECT COUNT(*) c FROM users WHERE created_at >= CURDATE()")->fetch()['c'];
$nowPosts = (int) db()->query("SELECT COUNT(*) c FROM posts WHERE created_at >= CURDATE() AND status='published'")->fetch()['c'];
$nowComments = (int) db()->query("SELECT COUNT(*) c FROM comments WHERE created_at >= CURDATE() AND status='visible'")->fetch()['c'];
$viewsToday = (int) db()->query("SELECT COUNT(*) c FROM post_views WHERE viewed_at >= CURDATE()")->fetch()['c'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin — <?= e(APP_NAME) ?></title>
  <link rel="stylesheet" href="<?= e(BASE_URL) ?>/assets/css/app.css">
</head>
<body class="admin-body">
<?php $active = 'dash'; require __DIR__ . '/_nav.php'; ?>
<main class="shell admin-main">
  <h1>Command center</h1>
  <div class="stat-grid">
    <div class="panel"><h3>New users today</h3><p class="big"><?= $nowUsers ?></p></div>
    <div class="panel"><h3>Posts today</h3><p class="big"><?= $nowPosts ?></p></div>
    <div class="panel"><h3>Comments today</h3><p class="big"><?= $nowComments ?></p></div>
    <div class="panel"><h3>Logged views today</h3><p class="big"><?= $viewsToday ?></p></div>
  </div>
  <p class="muted">Tune hot scores via cron <code>cron/hot_posts.php</code>. Purge old view logs with <code>cron/cleanup.php</code>.</p>
</main>
</body>
</html>
