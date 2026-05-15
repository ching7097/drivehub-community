<?php
declare(strict_types=1);
require dirname(__DIR__) . '/includes/bootstrap.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $cid = (int) ($_POST['comment_id'] ?? 0);
    if ($cid > 0) {
        if (!empty($_POST['hide'])) {
            Comment::setStatus($cid, 'hidden');
        }
        if (!empty($_POST['show'])) {
            Comment::setStatus($cid, 'visible');
        }
    }
    redirect(BASE_URL . '/admin/comments.php');
}

$rows = db()->query(
    'SELECT c.*, p.title AS post_title, p.id AS post_id, p.slug AS post_slug, u.nickname
     FROM comments c
     JOIN posts p ON p.id = c.post_id
     JOIN users u ON u.id = c.user_id
     ORDER BY c.id DESC
     LIMIT 120'
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Comments — Admin</title>
  <link rel="stylesheet" href="<?= e(BASE_URL) ?>/assets/css/app.css">
</head>
<body class="admin-body">
<?php require __DIR__ . '/_nav.php'; ?>
<main class="shell admin-main">
  <h1>Comments</h1>
  <table class="data-table">
    <thead><tr><th>ID</th><th>Post</th><th>User</th><th>Excerpt</th><th>Status</th><th></th></tr></thead>
    <tbody>
      <?php foreach ($rows as $c) : ?>
        <tr>
          <td><?= (int) $c['id'] ?></td>
          <td><a href="<?= e(post_url((int) $c['post_id'], (string) $c['post_slug'])) ?>" target="_blank"><?= e((string) $c['post_title']) ?></a></td>
          <td><?= e((string) $c['nickname']) ?></td>
          <td><?= e(mb_substr((string) $c['content'], 0, 120)) ?>…</td>
          <td><?= e((string) $c['status']) ?></td>
          <td>
            <form method="post" class="inline">
              <?= csrf_field() ?>
              <input type="hidden" name="comment_id" value="<?= (int) $c['id'] ?>">
              <button name="hide" value="1">Hide</button>
              <button name="show" value="1">Show</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</main>
</body>
</html>
