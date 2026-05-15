<?php
/** @var list<array<string,mixed>> $warRows */
$warRows = $warRows ?? [];
foreach ($warRows as $row) :
    $who = !empty($row['is_anonymous']) ? '익명' : (string) ($row['author_nickname'] ?? '');
    $snippet = mb_substr(preg_replace('/\s+/', ' ', strip_tags((string) ($row['content'] ?? ''))) ?? '', 0, 96);
    if (mb_strlen((string) ($row['content'] ?? '')) > 96) {
        $snippet .= '…';
    }
    $href = (isset($row['href_override']) && is_string($row['href_override']) && $row['href_override'] !== '')
      ? $row['href_override']
      : post_url((int) $row['post_id'], (string) ($row['post_slug'] ?? '')) . '#c' . (int) $row['id'];
    $likes = (int) ($row['like_count'] ?? 0);
    $dis = (int) ($row['dislike_count'] ?? 0);
    ?>
  <a class="comment-war-chip" href="<?= e($href) ?>">
    <span class="comment-war-chip__who"><?= e($who) ?></span>
    <span class="comment-war-chip__on"><?= e(mb_substr((string) ($row['post_title'] ?? ''), 0, 42)) ?><?= mb_strlen((string) ($row['post_title'] ?? '')) > 42 ? '…' : '' ?></span>
    <span class="comment-war-chip__txt"><?= e($snippet) ?></span>
    <span class="comment-war-chip__meta">
      <?= e(relative_time((string) ($row['created_at'] ?? ''))) ?>
      <?php if ($likes + $dis > 0) : ?>
        · <span class="comment-war-chip__votes">↑<?= $likes ?> ↓<?= $dis ?></span>
      <?php endif; ?>
    </span>
  </a>
<?php endforeach; ?>
