<?php
declare(strict_types=1);
require dirname(__DIR__) . '/includes/bootstrap.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    SiteSetting::set('meta_title_suffix', trim((string) ($_POST['meta_title_suffix'] ?? '')));
    SiteSetting::set('meta_description_default', trim((string) ($_POST['meta_description_default'] ?? '')));
    SiteSetting::set('adsense_client', trim((string) ($_POST['adsense_client'] ?? '')));
    SiteSetting::set('adsense_slot_header', trim((string) ($_POST['adsense_slot_header'] ?? '')));
    SiteSetting::set('adsense_slot_infeed', trim((string) ($_POST['adsense_slot_infeed'] ?? '')));
    SiteSetting::set('adsense_slot_sidebar', trim((string) ($_POST['adsense_slot_sidebar'] ?? '')));
    SiteSetting::set('og_image', trim((string) ($_POST['og_image'] ?? '')));
    SiteSetting::set('ga_id', trim((string) ($_POST['ga_id'] ?? '')));
    flash_set('success', 'SEO / monetization settings saved.');
    redirect(BASE_URL . '/admin/seo.php');
}

$vals = [
    'meta_title_suffix' => SiteSetting::get('meta_title_suffix', ''),
    'meta_description_default' => SiteSetting::get('meta_description_default', ''),
    'adsense_client' => SiteSetting::get('adsense_client', ''),
    'adsense_slot_header' => SiteSetting::get('adsense_slot_header', ''),
    'adsense_slot_infeed' => SiteSetting::get('adsense_slot_infeed', ''),
    'adsense_slot_sidebar' => SiteSetting::get('adsense_slot_sidebar', ''),
    'og_image' => SiteSetting::get('og_image', ''),
    'ga_id' => SiteSetting::get('ga_id', ''),
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>SEO — Admin</title>
  <link rel="stylesheet" href="<?= e(BASE_URL) ?>/assets/css/app.css">
</head>
<body class="admin-body">
<?php require __DIR__ . '/_nav.php'; ?>
<main class="shell admin-main">
  <h1>SEO & monetization</h1>
  <?php if ($msg = flash_get('success')) : ?><p class="flash ok"><?= e($msg) ?></p><?php endif; ?>
  <form method="post" class="panel">
    <?= csrf_field() ?>
    <label>Title suffix <input name="meta_title_suffix" value="<?= e((string) $vals['meta_title_suffix']) ?>"></label>
    <label>Default meta description <textarea name="meta_description_default" rows="3"><?= e((string) $vals['meta_description_default']) ?></textarea></label>
    <label>Open Graph image URL <input name="og_image" value="<?= e((string) $vals['og_image']) ?>"></label>
    <label>GA4 / GTM ID <input name="ga_id" value="<?= e((string) $vals['ga_id']) ?>"></label>
    <h3>AdSense (optional)</h3>
    <label>Client ID <input name="adsense_client" value="<?= e((string) $vals['adsense_client']) ?>" placeholder="ca-pub-..."></label>
    <label>Slot header <input name="adsense_slot_header" value="<?= e((string) $vals['adsense_slot_header']) ?>"></label>
    <label>Slot in-feed <input name="adsense_slot_infeed" value="<?= e((string) $vals['adsense_slot_infeed']) ?>"></label>
    <label>Slot sidebar <input name="adsense_slot_sidebar" value="<?= e((string) $vals['adsense_slot_sidebar']) ?>"></label>
    <button type="submit" class="btn primary">Save</button>
  </form>
  <p class="muted">Sitemap regenerates from <code>cron/sitemap_update.php</code>. Wire that cron for indexation velocity.</p>
</main>
</body>
</html>
