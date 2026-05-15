<?php
/** @var list<array<string,mixed>> $megaPosts */
$megaPosts = $megaPosts ?? [];
?>
<section class="home-mega" aria-labelledby="mega-hot">
  <div class="home-mega__bar">
    <h2 id="mega-hot" class="home-mega__title">MEGA HOT</h2>
    <a class="home-mega__more" href="<?= e(BASE_URL) ?>/hot.php">더보기</a>
  </div>
  <div class="home-mega__grid">
    <?php foreach (array_slice($megaPosts, 0, 6) as $i => $p) : ?>
      <?php
        $url = post_url((int) $p['id'], (string) $p['slug']);
        $img = post_image_src(isset($p['image_path']) ? (string) $p['image_path'] : null);
        $style = '';
        if (is_string($img) && $img !== '') {
            $style = 'background-image:linear-gradient(165deg,rgba(6,8,12,.12),rgba(6,8,12,.9)),url('
                . htmlspecialchars($img, ENT_QUOTES, 'UTF-8') . ')';
        }
        $xl = $i === 0;
        ?>
      <a class="home-mega__card home-mega__card--p<?= (int) $i ?><?= $xl ? ' home-mega__card--xl' : '' ?><?= $style === '' ? ' home-mega__card--bare' : '' ?>"
         href="<?= e($url) ?>"<?= $style !== '' ? ' style="' . htmlspecialchars($style, ENT_QUOTES, 'UTF-8') . '"' : '' ?>>
        <span class="home-mega__pill">HOT <?= e((string) round((float) ($p['hot_score'] ?? 0), 1)) ?></span>
        <span class="home-mega__board"><?= e((string) ($p['category_name'] ?? '')) ?></span>
        <span class="home-mega__t"><?= e((string) ($p['title'] ?? '')) ?></span>
        <span class="home-mega__meta"><?= (int) ($p['comment_count'] ?? 0) ?> 댓 · <?= number_format((int) ($p['view_count'] ?? 0)) ?> 조회</span>
      </a>
    <?php endforeach; ?>
  </div>
</section>
