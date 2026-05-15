<?php
declare(strict_types=1);
require dirname(__DIR__) . '/includes/bootstrap.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $uid = (int) ($_POST['user_id'] ?? 0);
    if ($uid > 0) {
        if (!empty($_POST['ban'])) {
            User::setBanned($uid, date('Y-m-d H:i:s', time() + 86400 * 30));
        }
        if (!empty($_POST['unban'])) {
            User::setBanned($uid, null);
        }
        if (!empty($_POST['make_admin'])) {
            User::setAdmin($uid, true);
        }
        if (!empty($_POST['remove_admin'])) {
            User::setAdmin($uid, false);
        }
    }
    redirect(BASE_URL . '/admin/users.php');
}

$page = max(1, (int) ($_GET['p'] ?? 1));
$users = User::listPaged($page, 40);

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Users — Admin</title>
  <link rel="stylesheet" href="<?= e(BASE_URL) ?>/assets/css/app.css">
</head>
<body class="admin-body">
<?php require __DIR__ . '/_nav.php'; ?>
<main class="shell admin-main">
  <h1>Users</h1>
  <table class="data-table">
    <thead><tr><th>ID</th><th>Email</th><th>Nick</th><th>Rep</th><th>Admin</th><th>Banned until</th><th>Actions</th></tr></thead>
    <tbody>
      <?php foreach ($users as $urow) : ?>
        <tr>
          <td><?= (int) $urow['id'] ?></td>
          <td><?= e((string) $urow['email']) ?></td>
          <td><?= e((string) $urow['nickname']) ?></td>
          <td><?= (int) $urow['reputation'] ?></td>
          <td><?= !empty($urow['is_admin']) ? 'Y' : '' ?></td>
          <td><?= e((string) ($urow['banned_until'] ?? '')) ?></td>
          <td>
            <form method="post" class="inline">
              <?= csrf_field() ?>
              <input type="hidden" name="user_id" value="<?= (int) $urow['id'] ?>">
              <button name="ban" value="1">Ban 30d</button>
              <button name="unban" value="1">Unban</button>
              <button name="make_admin" value="1">Admin+</button>
              <button name="remove_admin" value="1">Admin-</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <p><a href="?p=<?= $page + 1 ?>">Next</a></p>
</main>
</body>
</html>
