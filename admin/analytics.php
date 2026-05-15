<?php
declare(strict_types=1);
require dirname(__DIR__) . '/includes/bootstrap.php';
require_admin();

$weekUsers = (int) db()->query("SELECT COUNT(*) c FROM users WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)")->fetch()['c'];
$weekPosts = (int) db()->query("SELECT COUNT(*) c FROM posts WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)")->fetch()['c'];
$weekComments = (int) db()->query("SELECT COUNT(*) c FROM comments WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)")->fetch()['c'];
$indexedPosts = Post::countPublished();
$totalViews = (int) db()->query('SELECT COUNT(*) c FROM post_views')->fetch()['c'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Analytics — Admin</title>
  <link rel="stylesheet" href="<?= e(BASE_URL) ?>/assets/css/app.css">
</head>
<body class="admin-body">
<?php require __DIR__ . '/_nav.php'; ?>
<main class="shell admin-main">
  <h1>Analytics snapshot</h1>
  <div class="stat-grid">
    <div class="panel"><h3>Users (7d)</h3><p class="big"><?= $weekUsers ?></p></div>
    <div class="panel"><h3>Posts (7d)</h3><p class="big"><?= $weekPosts ?></p></div>
    <div class="panel"><h3>Comments (7d)</h3><p class="big"><?= $weekComments ?></p></div>
    <div class="panel"><h3>Published threads</h3><p class="big"><?= $indexedPosts ?></p></div>
    <div class="panel"><h3>Total logged views</h3><p class="big"><?= $totalViews ?></p></div>
  </div>
</main>
</body>
</html>
