<?php
declare(strict_types=1);
require dirname(__DIR__) . '/includes/bootstrap.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $pid = (int) ($_POST['post_id'] ?? 0);
    if ($pid > 0) {
        $cur = Post::find($pid);
        if ($cur) {
            if (!empty($_POST['hide']) && $cur['status'] === 'published') {
                Post::setStatus($pid, 'hidden');
                Category::bumpPostCount((int) $cur['category_id'], -1);
            }
            if (!empty($_POST['publish']) && $cur['status'] === 'hidden') {
                Post::setStatus($pid, 'published');
                Category::bumpPostCount((int) $cur['category_id'], 1);
            }
            if (!empty($_POST['delete'])) {
                Post::deleteHard($pid);
            }
        }
    }
    redirect(BASE_URL . '/admin/posts.php');
}

$rows = db()->query(
    "SELECT p.*, c.name AS category_name, u.nickname
     FROM posts p
     JOIN categories c ON c.id = p.category_id
     JOIN users u ON u.id = p.user_id
     ORDER BY p.id DESC
     LIMIT 80"
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Posts — Admin</title>
  <link rel="stylesheet" href="<?= e(BASE_URL) ?>/assets/css/app.css">
</head>
<body class="admin-body">
<?php require __DIR__ . '/_nav.php'; ?>
<main class="shell admin-main">
  <h1>Posts</h1>
  <table class="data-table">
    <thead><tr><th>ID</th><th>Title</th><th>Board</th><th>Author</th><th>Status</th><th></th></tr></thead>
    <tbody>
      <?php foreach ($rows as $p) : ?>
        <tr>
          <td><?= (int) $p['id'] ?></td>
          <td><a href="<?= e(post_url((int) $p['id'], (string) $p['slug'])) ?>" target="_blank" rel="noopener"><?= e((string) $p['title']) ?></a></td>
          <td><?= e((string) $p['category_name']) ?></td>
          <td><?= e((string) $p['nickname']) ?></td>
          <td><?= e((string) $p['status']) ?></td>
          <td>
            <form method="post" class="inline">
              <?= csrf_field() ?>
              <input type="hidden" name="post_id" value="<?= (int) $p['id'] ?>">
              <button name="hide" value="1">Hide</button>
              <button name="publish" value="1">Publish</button>
              <button name="delete" value="1" onclick="return confirm('Delete permanently?');">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</main>
</body>
</html>
