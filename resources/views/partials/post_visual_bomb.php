<?php
/** @var array $post */
/** @var list<array<string,mixed>> $galleryPosts */
$galleryPosts = $galleryPosts ?? [];
$catSlug = (string) ($post['category_slug'] ?? '');
$isDash = str_contains($catSlug, 'dashcam') || str_contains($catSlug, 'accident');
?>
<section class="post-visual-bomb" aria-label="관련 비주얼·썸네일">
  <header class="post-visual-bomb__head">
    <h2 class="post-visual-bomb__h">Related visuals<?= $isDash ? ' · dashcam & road' : '' ?></h2>
    <span class="post-visual-bomb__meta">More threads with photos from this board and brand.</span>
  </header>

  <?php if ($galleryPosts !== []) : ?>
    <div class="post-visual-bomb__wrap <?= $isDash ? 'post-visual-bomb__wrap--dashcam' : '' ?>">
      <div class="post-visual-bomb__scroller" tabindex="0">
        <?php foreach ($galleryPosts as $gi => $gp) : ?>
          <?php
            $acc = $isDash && ($gi % 5 === 0);
            $wide = !$isDash && ($gi % 7 === 0);
          ?>
          <a class="post-vb-card<?= $acc ? ' post-vb-card--accident' : '' ?><?= $wide ? ' post-vb-card--wide' : '' ?>"
             href="<?= e(post_url((int) $gp['id'], (string) ($gp['slug'] ?? ''))) ?>">
            <span class="post-vb-card__imgwrap">
              <img src="<?= e(post_display_thumb_url($gp)) ?>" alt="" loading="lazy" width="280" height="158">
            </span>
            <span class="post-vb-card__cap">
              <span class="post-vb-card__t"><?= e(mb_substr((string) ($gp['title'] ?? ''), 0, 44)) ?><?= mb_strlen((string) ($gp['title'] ?? '')) > 44 ? '…' : '' ?></span>
              <span class="post-vb-card__s">▲<?= (int) ($gp['like_count'] ?? 0) ?> · 댓<?= (int) ($gp['comment_count'] ?? 0) ?></span>
            </span>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  <?php endif; ?>
</section>
