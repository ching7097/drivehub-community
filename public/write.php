<?php
declare(strict_types=1);
require dirname(__DIR__) . '/includes/bootstrap.php';
require_login();

$prefSlug = (string) ($_GET['c'] ?? '');
$prefCat = $prefSlug !== '' ? Category::findBySlug($prefSlug) : null;
$prefCatId = $prefCat ? (int) $prefCat['id'] : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $me = current_user();
    if (!$me || User::isBanned($me)) {
        flash_set('error', 'Cannot post right now.');
        redirect(BASE_URL . '/index.php');
    }
    $catId = (int) ($_POST['category_id'] ?? 0);
    $title = trim((string) ($_POST['title'] ?? ''));
    $content = trim((string) ($_POST['content'] ?? ''));
    $brand = trim((string) ($_POST['vehicle_brand'] ?? ''));
    $anon = !empty($_POST['anonymous']);
    $cat = Category::find($catId);
    if (!$cat) {
        flash_set('error', 'Pick a valid board.');
        redirect(BASE_URL . '/write.php');
    }
    if (strlen($title) < 8 || strlen($content) < 20) {
        flash_set('error', 'Title and body need more detail (SEO landing pages need substance).');
        redirect(BASE_URL . '/write.php');
    }
    $imgPath = null;
    if (!empty($_FILES['image']['name'])) {
        $imgPath = save_uploaded_image($_FILES['image'], 'posts');
    }
    $pid = Post::create((int) $me['id'], $catId, $title, $content, $anon, $brand ?: null, $imgPath);
    $np = Post::find($pid);
    flash_set('success', 'Published — every good thread is an SEO asset.');
    redirect(post_url($pid, (string) $np['slug']));
}

$seo = [
    'title' => 'Write a post — ' . APP_NAME,
    'description' => 'Publish maintenance receipts, EV data, scam warnings, and debate starters.',
    'canonical' => BASE_URL . '/write.php',
    'og' => ['og:title' => 'Write', 'og:description' => 'Publish', 'og:type' => 'website', 'og:url' => BASE_URL . '/write.php'],
    'jsonLd' => null,
];
$activeNav = 'write';
$sideHot = Post::listTrending(8);
require APP_ROOT . '/resources/views/layouts/header.php';
?>
<div class="layout-grid">
  <div class="content">
    <h1 class="page-title">Start a high-retention thread</h1>
    <p class="lede">Specific titles outperform vague ones (e.g. “BMW 520i real maintenance cost — 3 years”).</p>
    <?php if ($msg = flash_get('error')) : ?><p class="flash err"><?= e($msg) ?></p><?php endif; ?>
    <form method="post" enctype="multipart/form-data" class="panel write-form">
      <?= csrf_field() ?>
      <label>Board
        <select name="category_id" required>
          <?php foreach (Category::all() as $c) : ?>
            <option value="<?= (int) $c['id'] ?>"<?= $prefCatId === (int) $c['id'] ? ' selected' : '' ?>><?= e($c['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <label>Title
        <input name="title" required maxlength="255" placeholder="Concrete, search-intent title">
      </label>
      <label>Brand tag (optional)
        <input name="vehicle_brand" maxlength="80" placeholder="Toyota, Tesla, BMW…">
      </label>
      <label>Body
        <textarea name="content" rows="14" required placeholder="Facts, costs, timelines, what you’d Google later."></textarea>
      </label>
      <label>Image (optional)
        <input type="file" name="image" accept="image/*">
      </label>
      <label class="check"><input type="checkbox" name="anonymous" value="1"> Post anonymously</label>
      <button type="submit" class="btn primary">Publish</button>
    </form>
  </div>
  <?php require APP_ROOT . '/resources/views/layouts/sidebar.php'; ?>
</div>
<?php
require APP_ROOT . '/resources/views/layouts/footer.php';
