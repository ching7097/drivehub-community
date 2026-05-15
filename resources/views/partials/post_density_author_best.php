<?php
/** @var list<array<string,mixed>> $bestComments */
/** @var list<array<string,mixed>> $authorOtherPosts */
/** @var list<array<string,mixed>> $authorOtherComments */
/** @var array $post */
$bestComments = $bestComments ?? [];
$authorOtherPosts = $authorOtherPosts ?? [];
$authorOtherComments = $authorOtherComments ?? [];
?>
<section class="post-density-split" aria-label="베스트 댓글·작성자 활동">
  <div class="post-density-split__col post-density-split__col--best">
    <h2 class="post-density-split__h">베스트 댓글</h2>
    <?php if ($bestComments === []) : ?>
      <p class="muted">아직 추천이 붙은 댓글이 없습니다.</p>
    <?php else : ?>
      <ul class="post-best-comments">
        <?php foreach ($bestComments as $bc) : ?>
          <li class="post-best-comments__li">
            <div class="post-bc-head">
              <strong><?= !empty($bc['is_anonymous']) ? '익명' : e((string) ($bc['nickname'] ?? '')) ?></strong>
              <span class="meta">▲ <?= (int) ($bc['like_count'] ?? 0) ?> · ▼ <?= (int) ($bc['dislike_count'] ?? 0) ?></span>
            </div>
            <p class="post-bc-body"><?= e(mb_substr((string) ($bc['content'] ?? ''), 0, 220)) ?><?= mb_strlen((string) ($bc['content'] ?? '')) > 220 ? '…' : '' ?></p>
            <a class="post-bc-jump" href="#c<?= (int) ($bc['id'] ?? 0) ?>">스레드에서 보기 →</a>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </div>
  <div class="post-density-split__col post-density-split__col--author">
    <h2 class="post-density-split__h">작성자 활동 이력</h2>
    <?php
      $ban = !empty($post['author_banned_until']) && strtotime((string) $post['author_banned_until']) > time();
    ?>
    <?php if ($ban) : ?>
      <p class="post-author-banflag">현재 <strong>활동 제한</strong> 상태 (<?= e((string) ($post['author_banned_until'] ?? '')) ?>까지)</p>
    <?php endif; ?>
    <?php if ($authorOtherPosts === [] && $authorOtherComments === []) : ?>
      <p class="muted">다른 활동 기록이 없습니다.</p>
    <?php else : ?>
      <?php if ($authorOtherPosts !== []) : ?>
        <h3 class="post-density-split__subh">최근 다른 글</h3>
        <ul class="thread-feed thread-feed--portal thread-feed--zebra forum-thread-feed post-density-feed">
          <?php foreach ($authorOtherPosts as $p2) : ?>
            <?php view('partials/home_thread_row.php', ['p' => $p2, 'pill' => null, 'rank' => null, 'heatMode' => 'tight', 'hideBoard' => false]); ?>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
      <?php if ($authorOtherComments !== []) : ?>
        <h3 class="post-density-split__subh">Comments elsewhere</h3>
        <ul class="profile-comment-history post-density-ch">
          <?php foreach ($authorOtherComments as $ac) : ?>
            <li>
              <a href="<?= e(post_url((int) ($ac['post_id'] ?? 0), (string) ($ac['post_slug'] ?? ''))) ?>#c<?= (int) ($ac['id'] ?? 0) ?>">
                <span class="profile-ch__on"><?= e(mb_substr((string) ($ac['post_title'] ?? ''), 0, 34)) ?><?= mb_strlen((string) ($ac['post_title'] ?? '')) > 34 ? '…' : '' ?></span>
                <span class="profile-ch__b"><?= e(mb_substr((string) ($ac['content'] ?? ''), 0, 64)) ?><?= mb_strlen((string) ($ac['content'] ?? '')) > 64 ? '…' : '' ?></span>
                <span class="profile-ch__m">▲<?= (int) ($ac['like_count'] ?? 0) ?></span>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</section>
