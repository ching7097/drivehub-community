<?php
/** @var list<array<string,mixed>> $photoRiver */
$photoRiver = $photoRiver ?? [];
if ($photoRiver === []) {
    return;
}
?>
<section class="home-river home-river--dense" aria-label="비주얼 썸네일 피드">
  <div class="home-river__scroller">
    <div class="home-river__track">
      <?php foreach ($photoRiver as $p) : ?>
        <?php
          $u = post_url((int) $p['id'], (string) $p['slug']);
          $thumb = post_river_thumb_url($p);
          $tit = (string) ($p['title'] ?? '');
          if (mb_strlen($tit) > 38) {
              $tit = mb_substr($tit, 0, 37) . '…';
          }
        ?>
        <a class="home-river__chip" href="<?= e($u) ?>">
          <img class="home-river__img" src="<?= e($thumb) ?>" alt="" loading="lazy" decoding="async" width="280" height="168">
          <span class="home-river__cap"><?= e($tit) ?></span>
          <span class="home-river__sub"><?= e((string) ($p['category_name'] ?? '')) ?> · <?= (int) ($p['comment_count'] ?? 0) ?>댓</span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
