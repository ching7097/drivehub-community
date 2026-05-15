<?php
declare(strict_types=1);
require dirname(__DIR__) . '/includes/bootstrap.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    if (!empty($_POST['create'])) {
        Advertisement::create([
            'slot' => trim((string) ($_POST['slot'] ?? 'sidebar')),
            'title' => trim((string) ($_POST['title'] ?? '')),
            'html' => (string) ($_POST['html'] ?? ''),
            'link_url' => trim((string) ($_POST['link_url'] ?? '')),
            'active' => !empty($_POST['active']) ? 1 : 0,
            'sort_order' => (int) ($_POST['sort_order'] ?? 0),
        ]);
    }
    if (!empty($_POST['delete_id'])) {
        Advertisement::delete((int) $_POST['delete_id']);
    }
    redirect(BASE_URL . '/admin/ads.php');
}

$rows = Advertisement::all();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Ads — Admin</title>
  <link rel="stylesheet" href="<?= e(BASE_URL) ?>/assets/css/app.css">
</head>
<body class="admin-body">
<?php require __DIR__ . '/_nav.php'; ?>
<main class="shell admin-main">
  <h1>Advertisements</h1>
  <p class="muted">Slots: <code>header</code>, <code>infeed</code>, <code>sidebar</code>. Mix direct HTML banners with AdSense placeholders in SEO settings.</p>
  <form method="post" class="panel">
    <?= csrf_field() ?>
    <input type="hidden" name="create" value="1">
    <label>Slot <input name="slot" value="sidebar" required></label>
    <label>Title <input name="title"></label>
    <label>HTML / embed <textarea name="html" rows="4"></textarea></label>
    <label>Click URL <input name="link_url"></label>
    <label>Sort <input type="number" name="sort_order" value="0"></label>
    <label class="check"><input type="checkbox" name="active" value="1" checked> Active</label>
    <button type="submit">Add placement</button>
  </form>
  <table class="data-table">
    <thead><tr><th>ID</th><th>Slot</th><th>Title</th><th>Active</th><th></th></tr></thead>
    <tbody>
      <?php foreach ($rows as $a) : ?>
        <tr>
          <td><?= (int) $a['id'] ?></td>
          <td><?= e((string) $a['slot']) ?></td>
          <td><?= e((string) ($a['title'] ?? '')) ?></td>
          <td><?= (int) $a['active'] ?></td>
          <td>
            <form method="post" onsubmit="return confirm('Delete?');">
              <?= csrf_field() ?>
              <input type="hidden" name="delete_id" value="<?= (int) $a['id'] ?>">
              <button>Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</main>
</body>
</html>
