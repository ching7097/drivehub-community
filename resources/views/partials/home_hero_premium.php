<?php
/** @var list<array<string,mixed>> $heroSlides */
/** @var array<string,mixed>|null $heroViral */
/** @var array<string,mixed> $homeStats */
/** @var array<string,int|string> $homeActivityPulse */
/** @var string $hottestBoard */
/** @var list<array<string,mixed>> $liveActivity */
/** @var string $trendingTopicTitle */
$heroSlides = $heroSlides ?? [];
$heroViral = $heroViral ?? null;
$homeActivityPulse = $homeActivityPulse ?? [];
$hottestBoard = $hottestBoard ?? '';
$liveActivity = $liveActivity ?? [];
$trendingTopicTitle = $trendingTopicTitle ?? '';
$online = (int) ($homeActivityPulse['online'] ?? 800);
$viewing = (int) ($homeActivityPulse['viewing_now'] ?? 7);
$burst = (string) ($homeActivityPulse['burst_label'] ?? 'Featured');
?>
<section class="home-hero-premium" aria-label="Featured">
  <div class="home-hero-premium__grid">
    <div class="home-hero-premium__left">
      <div class="home-hero-premium__eyebrow">
        <span class="home-hero-premium__live"><span class="live-dot" aria-hidden="true"></span> DriveHub</span>
        <span class="home-hero-premium__hint">Automotive media · owner stories</span>
      </div>

      <?php if ($heroSlides !== []) : ?>
        <div class="home-hero-premium__rotor" data-hero-rotor>
          <?php foreach ($heroSlides as $si => $sp) : ?>
            <img
              class="home-hero-premium__slide<?= $si === 0 ? ' is-on' : '' ?>"
              src="<?= e(post_display_thumb_url($sp)) ?>"
              alt=""
              width="960"
              height="540"
              loading="<?= $si === 0 ? 'eager' : 'lazy' ?>"
              decoding="async"
            >
          <?php endforeach; ?>
        </div>
        <div class="home-hero-premium__overlay">
          <p class="home-hero-premium__k">Featured</p>
          <a class="home-hero-premium__title" href="<?= e(post_url((int) $heroSlides[0]['id'], (string) ($heroSlides[0]['slug'] ?? ''))) ?>">
            <?= e(mb_substr((string) ($heroSlides[0]['title'] ?? ''), 0, 80)) ?><?= mb_strlen((string) ($heroSlides[0]['title'] ?? '')) > 80 ? '…' : '' ?>
          </a>
          <p class="home-hero-premium__sub"><?= e((string) ($heroSlides[0]['category_name'] ?? '')) ?> · <?= number_format((int) ($heroSlides[0]['comment_count'] ?? 0)) ?> comments · <?= number_format((int) ($heroSlides[0]['view_count'] ?? 0)) ?> views</p>
        </div>
      <?php endif; ?>

      <?php if (is_array($heroViral) && $heroViral !== []) : ?>
        <a class="home-hero-premium__secondary" href="<?= e(post_url((int) $heroViral['id'], (string) ($heroViral['slug'] ?? ''))) ?>">
          <span class="home-hero-premium__sec-k">Also popular</span>
          <span class="home-hero-premium__sec-t"><?= e(mb_substr((string) ($heroViral['title'] ?? ''), 0, 64)) ?><?= mb_strlen((string) ($heroViral['title'] ?? '')) > 64 ? '…' : '' ?></span>
        </a>
      <?php endif; ?>
    </div>

    <aside class="home-hero-premium__right" aria-label="Live snapshot">
      <div class="home-hero-premium__stat">
        <span class="home-hero-premium__stat-k">Readers online</span>
        <strong class="home-hero-premium__stat-v"><?= number_format($online) ?></strong>
      </div>
      <div class="home-hero-premium__stat home-hero-premium__stat--quiet">
        <span class="home-hero-premium__stat-k">24h posts · comments · views</span>
        <span class="home-hero-premium__stat-row">
          <strong><?= number_format((int) ($homeStats['posts24'] ?? 0)) ?></strong>
          <span class="home-hero-premium__dot">·</span>
          <strong><?= number_format((int) ($homeStats['comments24'] ?? 0)) ?></strong>
          <span class="home-hero-premium__dot">·</span>
          <strong><?= number_format((int) ($homeStats['views24'] ?? 0)) ?></strong>
        </span>
      </div>
      <div class="home-hero-premium__topic">
        <span class="home-hero-premium__topic-k">Trending topic</span>
        <p class="home-hero-premium__topic-v"><?= e(mb_substr($trendingTopicTitle, 0, 120)) ?><?= mb_strlen($trendingTopicTitle) > 120 ? '…' : '' ?></p>
      </div>
      <div class="home-hero-premium__viewers">
        <span class="home-hero-premium__vp-dot" aria-hidden="true"></span>
        <span><strong><?= $viewing ?></strong> reading with you · <em><?= e($burst) ?></em></span>
      </div>
      <div class="home-hero-premium__comments">
        <p class="home-hero-premium__comments-h">Latest comments</p>
        <ul>
          <?php foreach (array_slice($liveActivity, 0, 5) as $row) : ?>
            <?php
              $who = !empty($row['is_anonymous']) ? 'Member' : (string) ($row['author_nickname'] ?? '?');
              $sn = mb_substr(preg_replace('/\s+/', ' ', strip_tags((string) ($row['content'] ?? ''))) ?? '', 0, 52);
              if (mb_strlen((string) ($row['content'] ?? '')) > 52) {
                  $sn .= '…';
              }
              $href = post_url((int) ($row['post_id'] ?? 0), (string) ($row['post_slug'] ?? ''));
              if ((int) ($row['id'] ?? 0) > 0) {
                  $href .= '#c' . (int) $row['id'];
              }
            ?>
            <li><a href="<?= e($href) ?>"><span class="home-hero-premium__cw"><?= e($who) ?></span> <?= e($sn) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <p class="home-hero-premium__board">Busy board: <strong><?= e($hottestBoard) ?></strong></p>
    </aside>
  </div>
</section>
