<?php
/** @var list<array<string,mixed>> $imageBomb */
$imageBomb = $imageBomb ?? [];
?>
<section class="home-image-bomb" aria-labelledby="img-bomb-h">
  <header class="home-image-bomb__bar">
    <h2 id="img-bomb-h" class="home-image-bomb__title">비주얼</h2>
  </header>
  <div class="home-image-bomb__grid">
    <?php foreach ($imageBomb as $p) : ?>
      <?php
        $url = post_url((int) $p['id'], (string) $p['slug']);
        $img = post_image_src(isset($p['image_path']) ? (string) $p['image_path'] : null);
        ?>
      <a class="home-image-bomb__cell<?= $img === '' ? ' home-image-bomb__cell--bare' : '' ?>" href="<?= e($url) ?>">
        <?php if ($img !== '') : ?>
          <img src="<?= e($img) ?>" alt="" loading="lazy" decoding="async" width="200" height="112">
        <?php endif; ?>
        <span class="home-image-bomb__cap"><?= e(mb_substr((string) ($p['title'] ?? ''), 0, 56)) ?><?= mb_strlen((string) ($p['title'] ?? '')) > 56 ? '…' : '' ?></span>
        <span class="home-image-bomb__stat"><?= (int) ($p['comment_count'] ?? 0) ?> · <?= number_format((int) ($p['view_count'] ?? 0)) ?></span>
      </a>
    <?php endforeach; ?>
  </div>
</section>
