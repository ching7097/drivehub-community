<?php
/** @var array $c */
/** @var array $post */
/** @var int $depth */
$u = current_user();
$d = (int) $depth;
$isDel = isset($c['status']) && (string) $c['status'] === 'deleted';
?>
<li id="c<?= (int) $c['id'] ?>" class="comment-li depth-<?= min(6, $d) ?><?= $isDel ? ' comment-li--deleted' : '' ?>">
  <div class="comment-card<?= $isDel ? ' comment-card--deleted' : '' ?>">
    <?php if ($isDel) : ?>
      <p class="comment-tombstone">삭제된 댓글입니다. <span class="comment-tombstone__sub">(신고 누적 · 작성자 삭제 · 운영 정리)</span></p>
      <p class="comment-tombstone__meta">원문은 보관되지 않습니다.</p>
    <?php else : ?>
    <header class="comment-head">
      <strong><?= !empty($c['is_anonymous']) ? '익명' : e((string) $c['nickname']) ?></strong>
      <span class="meta"><?= e(relative_time((string) $c['created_at'])) ?> · ▲ <?= (int) $c['like_count'] ?> · ▼ <?= (int) $c['dislike_count'] ?></span>
    </header>
    <div class="comment-text"><?= nl2br(e((string) $c['content'])) ?></div>
    <?php if ($u && !User::isBanned($u)) : ?>
      <div class="comment-actions">
        <form method="post" class="inline">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="vote_comment">
          <input type="hidden" name="comment_id" value="<?= (int) $c['id'] ?>">
          <input type="hidden" name="value" value="1">
          <button type="submit" class="linkish">Recommend</button>
        </form>
        <form method="post" class="inline">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="vote_comment">
          <input type="hidden" name="comment_id" value="<?= (int) $c['id'] ?>">
          <input type="hidden" name="value" value="-1">
          <button type="submit" class="linkish">Downvote</button>
        </form>
        <details class="reply-box">
          <summary>Reply</summary>
          <form method="post" class="comment-compose">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="comment">
            <input type="hidden" name="parent_id" value="<?= (int) $c['id'] ?>">
            <textarea name="content" rows="3" required></textarea>
            <label class="check"><input type="checkbox" name="anonymous" value="1"> Anonymous</label>
            <button type="submit">Post reply</button>
          </form>
        </details>
        <form method="post" class="report-mini inline">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="report">
          <input type="hidden" name="target_type" value="comment">
          <input type="hidden" name="target_id" value="<?= (int) $c['id'] ?>">
          <select name="reason" required>
            <option value="">Report…</option>
            <option value="spam">Spam</option>
            <option value="harassment">Harassment</option>
            <option value="offtopic">Off-topic</option>
          </select>
          <button type="submit">Go</button>
        </form>
      </div>
    <?php endif; ?>
    <?php endif; ?>
  </div>
  <?php if (!empty($c['children'])) : ?>
    <ul class="comment-replies">
      <?php foreach ($c['children'] as $ch) : ?>
        <?php view('partials/comment_item.php', ['c' => $ch, 'post' => $post, 'depth' => $d + 1]); ?>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
</li>
