<?php
/** @var array $p */
/** @var string|null $pill */
/** @var int|null $rank 1-based row rank (HOT strip) */
/** @var bool $showDislikes debate-style row */
/** @var string $heatMode normal|strip|velocity|long|blast|rise|meme|debate|tight */
/** @var bool $hideBoard hide category chip (e.g. on single-board list) */
$pill = $pill ?? null;
$rank = isset($rank) ? (int) $rank : null;
$showDislikes = !empty($showDislikes);
$hideBoard = !empty($hideBoard);
$heatMode = isset($heatMode) ? (string) $heatMode : 'normal';
$clean = !empty($clean);
if ($clean && $pill !== null && $pill !== '' && (string) $pill !== 'HOT') {
    $pill = null;
}

$url = (isset($p['href']) && is_string($p['href']) && $p['href'] !== '')
    ? $p['href']
    : post_url((int) $p['id'], (string) ($p['slug'] ?? ''));
$comments = (int) $p['comment_count'];
$views = (int) $p['view_count'];
$likes = (int) $p['like_count'];
$dislikes = (int) $p['dislike_count'];
$cat = (string) $p['category_name'];
$time = relative_time((string) ($p['last_activity_at'] ?? $p['created_at']));
$hs = isset($p['hot_score']) ? (float) $p['hot_score'] : 0.0;
$thumbUrl = post_display_thumb_url($p);

$rankClass = '';
if ($rank === 1) {
    $rankClass = 'thread-rank--gold';
} elseif ($rank === 2) {
    $rankClass = 'thread-rank--silver';
} elseif ($rank === 3) {
    $rankClass = 'thread-rank--bronze';
}

$rowHeat = [];
if (!$clean) {
    if ($comments >= 55 || $hs >= 120) {
        $rowHeat[] = 'thread-row--heat-max';
    } elseif ($comments >= 32 || $hs >= 55) {
        $rowHeat[] = 'thread-row--heat-high';
    } elseif ($comments >= 16 || $likes >= 20) {
        $rowHeat[] = 'thread-row--heat-mid';
    }
    if ($heatMode === 'velocity') {
        $rowHeat[] = 'thread-row--velocity';
    }
    if ($heatMode === 'blast') {
        $rowHeat[] = 'thread-row--blast';
    }
    if ($heatMode === 'rise') {
        $rowHeat[] = 'thread-row--rise';
    }
    if ($heatMode === 'meme') {
        $rowHeat[] = 'thread-row--meme';
    }
    if ($heatMode === 'debate') {
        $rowHeat[] = 'thread-row--debate';
    }
    if ($heatMode === 'strip') {
        $rowHeat[] = 'thread-row--topstrip';
    }
}
$rowHeatS = $rowHeat !== [] ? ' ' . implode(' ', $rowHeat) : '';

$showTrendArrow = !$clean && ($heatMode === 'rise' || $heatMode === 'velocity') && $comments >= 6;
$burst = !$clean && $comments >= 20 && !$showTrendArrow;
?>
<li class="thread-row thread-row--portal<?= $clean ? ' thread-row--clean' : '' ?><?= e($rowHeatS) ?>" data-post-id="<?= (int) $p['id'] ?>">
  <a class="thread-row__link thread-row__link--thumb" href="<?= e($url) ?>">
    <span class="thread-row__cluster">
      <span class="thread-thumb-col" aria-hidden="true">
        <span class="thread-thumb thread-thumb--photo"><img src="<?= e($thumbUrl) ?>" alt="" loading="lazy" decoding="async" width="88" height="50"></span>
      </span>

      <?php if (!$clean) : ?>
        <?php if ($rank !== null && $rank > 0) : ?>
          <span class="thread-rank <?= e($rankClass) ?>" aria-hidden="true"><?= $rank ?></span>
        <?php else : ?>
          <span class="thread-rank thread-rank--ghost" aria-hidden="true">·</span>
        <?php endif; ?>
      <?php endif; ?>

      <span class="thread-row__maincol">
        <span class="thread-row__title-line">
        <?php if ($pill !== null && $pill !== '') : ?>
          <?php
            $pillClass = 'thread-pill';
            if (str_starts_with((string) $pill, 'TOP')) {
                $pillClass .= ' thread-pill--top';
            } elseif ((string) $pill === '급행' || (string) $pill === '급상승') {
                $pillClass .= ' thread-pill--rise';
            } elseif (str_contains((string) $pill, '폭발') || (string) $pill === '불타는') {
                $pillClass .= ' thread-pill--blast';
            } elseif ((string) $pill === 'HOT' || (string) $pill === '불씨') {
                $pillClass .= ' thread-pill--hot';
            } elseif ((string) $pill === 'REC') {
                $pillClass .= ' thread-pill--rec';
            } elseif ((string) $pill === '전쟁') {
                $pillClass .= ' thread-pill--war';
            } elseif ((string) $pill === '분노') {
                $pillClass .= ' thread-pill--rage';
            } elseif ((string) $pill === 'flex') {
                $pillClass .= ' thread-pill--flex';
            }
          ?>
          <span class="<?= e($pillClass) ?>"><?= e($pill) ?></span>
        <?php endif; ?>
        <?php if ($showTrendArrow) : ?>
          <span class="thread-trend-arrow" aria-hidden="true" title="급상승">↗</span>
        <?php endif; ?>
        <?php if (!$hideBoard) : ?>
          <span class="thread-board" title="게시판"><?= e($cat) ?></span>
        <?php endif; ?>
        <span class="thread-title"><?= e((string) $p['title']) ?></span>
      </span>
      <span class="thread-row__submeta">
        <?php if ($burst) : ?>
          <span class="thread-burst" title="Active thread">Active</span>
        <?php endif; ?>
        <?php if (!$clean && $hs > 0) : ?>
          <span class="thread-hotmeter<?= $comments >= 28 ? ' thread-hotmeter--pulse' : '' ?>" title="HOT score">HOT <?= e((string) round($hs, 1)) ?></span>
        <?php endif; ?>
        <span class="thread-time"><?= e($time !== '' ? $time : '방금') ?></span>
        </span>
      </span>
    </span>

    <span class="thread-row__statcol" aria-label="댓글, 조회, 반응">
      <span class="thread-stat thread-stat--comments<?= $comments >= 28 ? ' thread-stat--spike' : '' ?>" title="댓글">
        <b><?= number_format($comments) ?></b>
        <small>댓글</small>
      </span>
      <span class="thread-stat thread-stat--views" title="조회">
        <b><?= number_format($views) ?></b>
        <small>조회</small>
      </span>
      <?php if (!$clean) : ?>
        <span class="thread-stat thread-stat--likes" title="추천">
          <b><?= number_format($likes) ?></b>
          <small>추천</small>
        </span>
        <?php if ($showDislikes) : ?>
          <span class="thread-stat thread-stat--dis" title="비추">
            <b><?= number_format($dislikes) ?></b>
            <small>비추</small>
          </span>
        <?php endif; ?>
      <?php endif; ?>
    </span>
  </a>
</li>
