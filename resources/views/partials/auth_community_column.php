<?php
/** @var array $authCtx */
/** @var string $mode login|register */
$mode = isset($mode) ? (string) $mode : 'login';
$hot = $authCtx['hot'] ?? [];
$thumbs = $authCtx['thumbs'] ?? [];
$live = $authCtx['live'] ?? [];
$war = $authCtx['war'] ?? [];
$evFight = $authCtx['evFight'] ?? [];
$boards = $authCtx['boards'] ?? [];
$pulse = (int) ($authCtx['pulseOnline'] ?? 800);
$members = (int) ($authCtx['memberCount'] ?? 0);
?>
<div class="auth-feed" aria-label="커뮤니티 실시간 미리보기">
  <div class="auth-feed__hero">
    <div class="auth-feed__hero-bg" aria-hidden="true"></div>
    <div class="auth-feed__hero-inner">
      <p class="auth-feed__kicker">
        <span class="auth-pulse-dot" aria-hidden="true"></span>
        지금 <strong><?= number_format($pulse) ?></strong>명 근처에서 돌아다님
        <?php if ($members > 0) : ?>
          · 회원 <strong><?= number_format($members) ?></strong>
        <?php endif; ?>
      </p>
      <h2 class="auth-feed__h2"><?= $mode === 'register' ? 'Preview the community.' : 'See what members are publishing.' ?></h2>
      <div class="auth-board-pills" role="list">
        <?php foreach ($boards as $b) : ?>
          <a role="listitem" class="auth-board-pill" href="<?= e(category_url((string) $b['slug'])) ?>">
            <span class="auth-board-pill__n"><?= e((string) $b['name']) ?></span>
            <span class="auth-board-pill__c"><?= number_format((int) ($b['post_count'] ?? 0)) ?></span>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <div class="auth-feed__cols">
    <section class="auth-feed__block" aria-labelledby="auth-hot-title">
      <div class="auth-feed__bar">
        <h3 id="auth-hot-title" class="auth-feed__title"><span class="auth-tag auth-tag--hot">HOT</span> Trending threads</h3>
        <a class="auth-feed__more" href="<?= e(BASE_URL) ?>/hot.php">전체 →</a>
      </div>
      <ul class="thread-feed thread-feed--portal thread-feed--auth">
        <?php
        $i = 0;
        foreach ($hot as $p) :
            $i++;
            if ($i > 18) {
                break;
            }
            view('partials/home_thread_row.php', [
                'p' => $p,
                'pill' => $i <= 3 ? 'HOT' : null,
                'rank' => null,
                'heatMode' => 'normal',
                'hideBoard' => false,
                'showDislikes' => false,
                'clean' => true,
            ]);
        endforeach;
        ?>
      </ul>
    </section>

    <div class="auth-feed__rail">
      <section class="auth-feed__block" aria-labelledby="auth-thumb-title">
        <div class="auth-feed__bar">
          <h3 id="auth-thumb-title" class="auth-feed__title">비주얼 썸네일</h3>
          <span class="auth-feed__hint">사진·블박·튜닝</span>
        </div>
        <div class="auth-thumb-grid">
          <?php
          $ti = 0;
          foreach ($thumbs as $tp) :
              $ti++;
              if ($ti > 16) {
                  break;
              }
              $tu = post_river_thumb_url($tp);
              $href = post_url((int) $tp['id'], (string) ($tp['slug'] ?? ''));
              ?>
            <a class="auth-thumb-tile" href="<?= e($href) ?>">
              <img src="<?= e($tu) ?>" alt="" loading="lazy" decoding="async" width="200" height="112">
              <span class="auth-thumb-tile__meta">
                <span class="auth-thumb-tile__cc"><?= number_format((int) ($tp['comment_count'] ?? 0)) ?></span>
                <span class="auth-thumb-tile__vc"><?= number_format((int) ($tp['view_count'] ?? 0)) ?></span>
              </span>
            </a>
          <?php endforeach; ?>
        </div>
      </section>

      <section class="auth-feed__block" aria-labelledby="auth-live-title">
        <div class="auth-feed__bar">
          <h3 id="auth-live-title" class="auth-feed__title"><span class="auth-pulse-dot auth-pulse-dot--inline" aria-hidden="true"></span> 방금 달린 댓글</h3>
        </div>
        <ul class="auth-live-lines">
          <?php foreach ($live as $row) : ?>
            <?php
              $who = !empty($row['is_anonymous']) ? '익명' : (string) ($row['author_nickname'] ?? '?');
              $snippet = mb_substr(preg_replace('/\s+/', ' ', strip_tags((string) ($row['content'] ?? ''))) ?? '', 0, 64);
              if (mb_strlen((string) ($row['content'] ?? '')) > 64) {
                  $snippet .= '…';
              }
              $ov = isset($row['href_override']) && is_string($row['href_override']) && $row['href_override'] !== ''
                ? (string) $row['href_override']
                : null;
              if ($ov !== null) {
                  $href = $ov;
              } else {
                  $base = post_url((int) ($row['post_id'] ?? 0), (string) ($row['post_slug'] ?? ''));
                  $href = !empty($row['synthetic']) || (int) ($row['id'] ?? 0) < 1
                    ? $base
                    : $base . '#c' . (int) $row['id'];
              }
            ?>
            <li>
              <a class="auth-live-line" href="<?= e($href) ?>">
                <span class="auth-live-line__who"><?= e($who) ?></span>
                <span class="auth-live-line__snip"><?= e($snippet) ?></span>
                <?php
                  $__pt = (string) ($row['post_title'] ?? '');
                  $__ps = mb_substr($__pt, 0, 28) . (mb_strlen($__pt) > 28 ? '…' : '');
                ?>
                <span class="auth-live-line__on"><?= e($__ps) ?></span>
                <span class="auth-live-line__t"><?= e(relative_time((string) ($row['created_at'] ?? ''))) ?></span>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </section>

      <section class="auth-feed__block" aria-labelledby="auth-war-title">
        <div class="auth-feed__bar">
          <h3 id="auth-war-title" class="auth-feed__title"><span class="auth-tag auth-tag--war">TOP</span> Most engaged comments</h3>
        </div>
        <ul class="auth-war-chips">
          <?php foreach ($war as $w) : ?>
            <?php
              $wbody = mb_substr(preg_replace('/\s+/', ' ', strip_tags((string) ($w['content'] ?? ''))) ?? '', 0, 80);
              if (mb_strlen((string) ($w['content'] ?? '')) > 80) {
                  $wbody .= '…';
              }
              $wov = isset($w['href_override']) && is_string($w['href_override']) && $w['href_override'] !== ''
                ? (string) $w['href_override']
                : null;
              if ($wov !== null) {
                  $whref = $wov;
              } else {
                  $wbase = post_url((int) ($w['post_id'] ?? 0), (string) ($w['post_slug'] ?? ''));
                  $whref = (int) ($w['id'] ?? 0) > 0 ? $wbase . '#c' . (int) $w['id'] : $wbase;
              }
              $catLab = (string) ($w['category_name'] ?? '');
            ?>
            <li>
              <a class="auth-war-chip" href="<?= e($whref) ?>">
                <span class="auth-war-chip__votes">↕ <?= number_format((int) ($w['like_count'] ?? 0) + (int) ($w['dislike_count'] ?? 0)) ?></span>
                <span class="auth-war-chip__body"><?= e($wbody) ?></span>
                <?php if ($catLab !== '') : ?>
                  <span class="auth-war-chip__cat"><?= e($catLab) ?></span>
                <?php endif; ?>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </section>

      <section class="auth-feed__block" aria-labelledby="auth-ev-title">
        <div class="auth-feed__bar">
          <h3 id="auth-ev-title" class="auth-feed__title">EV · imports · dashcam</h3>
          <a class="auth-feed__more" href="<?= e(hub_topic_url('ev-charging-wars')) ?>">허브</a>
        </div>
        <ul class="thread-feed thread-feed--portal thread-feed--auth thread-feed--auth-compact">
          <?php
          $ei = 0;
          foreach ($evFight as $ep) :
              $ei++;
              if ($ei > 8) {
                  break;
              }
              view('partials/home_thread_row.php', [
                  'p' => $ep,
                  'pill' => $ei <= 2 ? 'HOT' : null,
                  'rank' => null,
                  'heatMode' => 'normal',
                  'hideBoard' => false,
                  'showDislikes' => false,
                  'clean' => true,
              ]);
          endforeach;
          ?>
        </ul>
      </section>
    </div>
  </div>
</div>
