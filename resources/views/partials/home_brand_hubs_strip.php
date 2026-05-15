<?php
/** @var list<array{slug:string,label:string,posts:list<array<string,mixed>>,thumbs:list<array<string,mixed>>}> $brandHubStrip */
$brandHubStrip = $brandHubStrip ?? [];
if ($brandHubStrip === []) {
    return;
}
?>
<section class="home-brand-strip" aria-label="브랜드 미니 허브">
  <header class="home-brand-strip__head">
    <h2 class="home-brand-strip__title">Brand lounges</h2>
    <a class="home-brand-strip__all" href="<?= e(hubs_directory_url()) ?>">허브 전체</a>
  </header>
  <div class="home-brand-strip__scroller">
    <?php foreach ($brandHubStrip as $hub) : ?>
      <?php
        $slug = (string) ($hub['slug'] ?? '');
        $label = (string) ($hub['label'] ?? $slug);
        $posts = $hub['posts'] ?? [];
        $thumbs = $hub['thumbs'] ?? [];
        $bannerPost = $thumbs[0] ?? $posts[0] ?? null;
        if ($bannerPost === null) {
            continue;
        }
        ?>
      <article class="home-brand-card">
        <a class="home-brand-card__banner" href="<?= e(hub_brand_url($slug)) ?>" style="background-image:url('<?= e(post_display_thumb_url($bannerPost)) ?>')">
          <span class="home-brand-card__logo"><?= e($label) ?></span>
          <span class="home-brand-card__go">Explore →</span>
        </a>
        <div class="home-brand-card__thumbs">
          <?php foreach (array_slice($thumbs, 0, 3) as $tp) : ?>
            <a class="home-brand-card__t" href="<?= e(post_url((int) $tp['id'], (string) ($tp['slug'] ?? ''))) ?>">
              <img src="<?= e(post_display_thumb_url($tp)) ?>" alt="" loading="lazy" width="120" height="68">
            </a>
          <?php endforeach; ?>
        </div>
        <ul class="home-brand-card__posts">
          <?php foreach (array_slice($posts, 0, 4) as $pp) : ?>
            <li>
              <a href="<?= e(post_url((int) $pp['id'], (string) ($pp['slug'] ?? ''))) ?>">
                <span class="home-brand-card__pt"><?= e(mb_substr((string) ($pp['title'] ?? ''), 0, 42)) ?><?= mb_strlen((string) ($pp['title'] ?? '')) > 42 ? '…' : '' ?></span>
                <span class="home-brand-card__pm"><?= number_format((int) ($pp['comment_count'] ?? 0)) ?></span>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </article>
    <?php endforeach; ?>
  </div>
</section>
