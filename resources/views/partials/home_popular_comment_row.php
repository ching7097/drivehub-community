<?php
/** @var array<string,mixed> $row */
$who = !empty($row['is_anonymous']) ? '익명' : (string) ($row['author_nickname'] ?? '유저');
$snippet = mb_substr(preg_replace('/\s+/', ' ', strip_tags((string) ($row['content'] ?? ''))) ?? '', 0, 96);
if (mb_strlen((string) ($row['content'] ?? '')) > 96) {
    $snippet .= '…';
}
$href = post_url((int) $row['post_id'], (string) $row['post_slug']);
if ((int) ($row['id'] ?? 0) > 0) {
    $href .= '#c' . (int) $row['id'];
}
$likes = (int) ($row['like_count'] ?? 0);
$dis = (int) ($row['dislike_count'] ?? 0);
$cat = (string) ($row['category_name'] ?? '');
$t = relative_time((string) ($row['created_at'] ?? ''));
$heat = $likes >= 12 ? 'popular-comment-feed__li--hot' : ($likes >= 4 ? 'popular-comment-feed__li--warm' : '');
?>
<li class="popular-comment-feed__li <?= e($heat) ?>">
  <a class="popular-comment-feed__a" href="<?= e($href) ?>">
    <span class="popular-comment-feed__top">
      <span class="popular-comment-feed__who"><?= e($who) ?></span>
      <?php if ($cat !== '') : ?>
        <span class="popular-comment-feed__board"><?= e($cat) ?></span>
      <?php endif; ?>
      <span class="popular-comment-feed__on"><?= e((string) ($row['post_title'] ?? '')) ?></span>
      <span class="popular-comment-feed__stats" aria-label="추천·비추">
        <span class="pc-stat pc-stat--up">▲ <?= number_format($likes) ?></span>
        <?php if ($dis > 0) : ?>
          <span class="pc-stat pc-stat--dn">▼ <?= number_format($dis) ?></span>
        <?php endif; ?>
      </span>
      <span class="popular-comment-feed__time"><?= e($t !== '' ? $t : '방금') ?></span>
    </span>
    <span class="popular-comment-feed__snippet"><?= e($snippet) ?></span>
  </a>
</li>
