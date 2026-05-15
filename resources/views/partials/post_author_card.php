<?php
/** @var array $post */
$join = isset($post['author_joined_at']) ? (string) $post['author_joined_at'] : '';
?>
<div class="post-author-card">
  <div class="post-author-card__avatar" aria-hidden="true"><?= e(mb_substr((string) ($post['author_nickname'] ?? '?'), 0, 1)) ?></div>
  <div>
    <p class="post-author-card__name"><?= !empty($post['is_anonymous']) ? 'Anonymous' : e((string) ($post['author_nickname'] ?? '')) ?></p>
    <p class="post-author-card__meta">Rep <?= (int) ($post['author_reputation'] ?? 0) ?><?= $join !== '' ? ' · Member since ' . e(date('M j, Y', strtotime($join))) : '' ?></p>
  </div>
</div>
