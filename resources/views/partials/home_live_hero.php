<?php
/** @var list<array<string,mixed>> $heroSlides */
/** @var array<string,mixed>|null $heroViral */
/** @var array<string,mixed> $homeStats */
/** @var array<string,int|string> $homeActivityPulse */
/** @var string $hottestBoard */
/** @var list<array<string,mixed>> $liveActivity */
$heroSlides = $heroSlides ?? [];
$heroViral = $heroViral ?? null;
$homeActivityPulse = $homeActivityPulse ?? [];
$hottestBoard = $hottestBoard ?? '';
$liveActivity = $liveActivity ?? [];
$online = (int) ($homeActivityPulse['online'] ?? 800);
$viewing = (int) ($homeActivityPulse['viewing_now'] ?? 7);
$burst = (string) ($homeActivityPulse['burst_label'] ?? 'Featured');
?>
<section class="home-live-hero" aria-label="Featured">
  <div class="home-live-hero__grid">
    <div class="home-live-hero__left">
      <div class="home-live-hero__livebar">
        <span class="home-live-hero__live"><span class="live-dot" aria-hidden="true"></span> LIVE</span>
        <span class="home-live-hero__livehint">Community pulse · live picks</span>
      </div>

      <?php if ($heroSlides !== []) : ?>
        <div class="home-live-hero__rotor" data-hero-rotor>
          <?php foreach ($heroSlides as $si => $sp) : ?>
            <img
              class="home-live-hero__slide-img<?= $si === 0 ? ' is-on' : '' ?>"
              src="<?= e(post_display_thumb_url($sp)) ?>"
              alt=""
              width="960"
              height="540"
              loading="<?= $si === 0 ? 'eager' : 'lazy' ?>"
              decoding="async"
            >
          <?php endforeach; ?>
        </div>
        <div class="home-live-hero__rotor-fg">
          <p class="home-live-hero__hotk">Featured</p>
          <a class="home-live-hero__hottitle" href="<?= e(post_url((int) $heroSlides[0]['id'], (string) ($heroSlides[0]['slug'] ?? ''))) ?>">
            <?= e(mb_substr((string) ($heroSlides[0]['title'] ?? ''), 0, 72)) ?><?= mb_strlen((string) ($heroSlides[0]['title'] ?? '')) > 72 ? '…' : '' ?>
          </a>
          <div class="home-live-hero__hotmeta">
            <span><?= e((string) ($heroSlides[0]['category_name'] ?? '')) ?></span>
            <span>댓 <?= number_format((int) ($heroSlides[0]['comment_count'] ?? 0)) ?></span>
            <span>조회 <?= number_format((int) ($heroSlides[0]['view_count'] ?? 0)) ?></span>
          </div>
        </div>
      <?php endif; ?>

      <?php if (is_array($heroViral) && $heroViral !== []) : ?>
        <a class="home-live-hero__viral" href="<?= e(post_url((int) $heroViral['id'], (string) ($heroViral['slug'] ?? ''))) ?>">
          <span class="home-live-hero__viral-tag">Popular</span>
          <span class="home-live-hero__viral-t"><?= e(mb_substr((string) ($heroViral['title'] ?? ''), 0, 64)) ?><?= mb_strlen((string) ($heroViral['title'] ?? '')) > 64 ? '…' : '' ?></span>
          <span class="home-live-hero__viral-m">댓글 <?= number_format((int) ($heroViral['comment_count'] ?? 0)) ?> · <?= e(relative_time((string) ($heroViral['last_activity_at'] ?? $heroViral['created_at'] ?? ''))) ?></span>
        </a>
      <?php endif; ?>
    </div>

    <aside class="home-live-hero__right" aria-label="Activity">
      <div class="home-live-hero__statwall">
        <div class="home-live-hero__stat home-live-hero__stat--pulse">
          <span class="home-live-hero__stat-k">Readers online</span>
          <strong class="home-live-hero__stat-v"><?= number_format($online) ?></strong>
          <span class="home-live-hero__stat-s">Estimated activity</span>
        </div>
        <div class="home-live-hero__stat">
          <span class="home-live-hero__stat-k">24h posts</span>
          <strong class="home-live-hero__stat-v"><?= number_format((int) ($homeStats['posts24'] ?? 0)) ?></strong>
        </div>
        <div class="home-live-hero__stat">
          <span class="home-live-hero__stat-k">24h comments</span>
          <strong class="home-live-hero__stat-v"><?= number_format((int) ($homeStats['comments24'] ?? 0)) ?></strong>
        </div>
        <div class="home-live-hero__stat">
          <span class="home-live-hero__stat-k">24h views</span>
          <strong class="home-live-hero__stat-v"><?= number_format((int) ($homeStats['views24'] ?? 0)) ?></strong>
        </div>
      </div>

      <div class="home-live-hero__boardpulse">
        <span class="home-live-hero__bp-k">Busiest board</span>
        <strong class="home-live-hero__bp-v"><?= e($hottestBoard) ?></strong>
      </div>

      <div class="home-live-hero__viewpulse">
        <span class="home-live-hero__vp-dot" aria-hidden="true"></span>
        <strong><?= $viewing ?></strong> reading this story
        <span class="home-live-hero__vp-burst"><?= e($burst) ?></span>
      </div>

      <div class="home-live-hero__minilive">
        <p class="home-live-hero__minih">Latest comments</p>
        <ul class="home-live-hero__minilist">
          <?php foreach (array_slice($liveActivity, 0, 5) as $row) : ?>
            <?php
              $who = !empty($row['is_anonymous']) ? '익명' : (string) ($row['author_nickname'] ?? '?');
              $sn = mb_substr(preg_replace('/\s+/', ' ', strip_tags((string) ($row['content'] ?? ''))) ?? '', 0, 48);
              if (mb_strlen((string) ($row['content'] ?? '')) > 48) {
                  $sn .= '…';
              }
              $href = post_url((int) ($row['post_id'] ?? 0), (string) ($row['post_slug'] ?? ''));
              if ((int) ($row['id'] ?? 0) > 0) {
                  $href .= '#c' . (int) $row['id'];
              }
            ?>
            <li><a href="<?= e($href) ?>"><span class="home-live-hero__mw"><?= e($who) ?></span> <?= e($sn) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
    </aside>
  </div>
</section>
