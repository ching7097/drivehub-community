<?php /** @var string $active */ ?>
<header class="admin-header shell">
  <strong>Admin</strong>
  <nav>
    <a href="<?= e(BASE_URL) ?>/admin/dashboard.php" class="<?= ($active ?? '') === 'dash' ? 'active' : '' ?>">Dashboard</a>
    <a href="<?= e(BASE_URL) ?>/admin/users.php">Users</a>
    <a href="<?= e(BASE_URL) ?>/admin/posts.php">Posts</a>
    <a href="<?= e(BASE_URL) ?>/admin/comments.php">Comments</a>
    <a href="<?= e(BASE_URL) ?>/admin/reports.php">Reports</a>
    <a href="<?= e(BASE_URL) ?>/admin/ads.php">Ads</a>
    <a href="<?= e(BASE_URL) ?>/admin/seo.php">SEO</a>
    <a href="<?= e(BASE_URL) ?>/admin/analytics.php">Analytics</a>
    <a href="<?= e(BASE_URL) ?>/index.php">Site</a>
  </nav>
</header>
