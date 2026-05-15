<?php
declare(strict_types=1);
require dirname(__DIR__) . '/includes/bootstrap.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $rid = (int) ($_POST['report_id'] ?? 0);
    if ($rid > 0) {
        if (!empty($_POST['review'])) {
            Report::setStatus($rid, 'reviewed');
        }
        if (!empty($_POST['dismiss'])) {
            Report::setStatus($rid, 'dismissed');
        }
    }
    redirect(BASE_URL . '/admin/reports.php');
}

$rows = Report::listOpen(200);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reports — Admin</title>
  <link rel="stylesheet" href="<?= e(BASE_URL) ?>/assets/css/app.css">
</head>
<body class="admin-body">
<?php require __DIR__ . '/_nav.php'; ?>
<main class="shell admin-main">
  <h1>Reports</h1>
  <table class="data-table">
    <thead><tr><th>ID</th><th>Reporter</th><th>Target</th><th>Reason</th><th>When</th><th></th></tr></thead>
    <tbody>
      <?php foreach ($rows as $r) : ?>
        <tr>
          <td><?= (int) $r['id'] ?></td>
          <td><?= e((string) ($r['reporter_nick'] ?? '')) ?></td>
          <td><?= e((string) $r['target_type']) ?> #<?= (int) $r['target_id'] ?></td>
          <td><?= e((string) $r['reason']) ?><?php if (!empty($r['detail'])) : ?><div class="muted"><?= e((string) $r['detail']) ?></div><?php endif; ?></td>
          <td><?= e((string) $r['created_at']) ?></td>
          <td>
            <form method="post" class="inline">
              <?= csrf_field() ?>
              <input type="hidden" name="report_id" value="<?= (int) $r['id'] ?>">
              <button name="review" value="1">Reviewed</button>
              <button name="dismiss" value="1">Dismiss</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</main>
</body>
</html>
