<?php
/** @var array $me */
/** @var list<array<string,mixed>> $recentPosts */
/** @var list<array<string,mixed>> $recentComments */
/** @var list<array<string,mixed>> $brandRows */
/** @var array<string,int|string> $pulseG */
$recentPosts = $recentPosts ?? [];
$recentComments = $recentComments ?? [];
$brandRows = $brandRows ?? [];
$pulseG = $pulseG ?? community_pulse_global();
?>
<div class="profile-operated">
  <?php view('partials/community_pulse_strip.php', ['variant' => 'global', 'pulse' => $pulseG]); ?>

  <div class="profile-hero panel">
    <div class="profile-hero__main">
      <div class="profile-avatar" aria-hidden="true"><?= e(mb_substr((string) ($me['nickname'] ?? '?'), 0, 1)) ?></div>
      <div>
        <h1 class="profile-nick"><?= e((string) ($me['nickname'] ?? '')) ?></h1>
        <p class="profile-since">멤버 시작 <?= e(relative_time((string) ($me['created_at'] ?? ''))) ?> · 가입 <?= e(date('Y.m.d', strtotime((string) ($me['created_at'] ?? 'now')))) ?></p>
        <p class="profile-rep">평판 <strong><?= (int) ($me['reputation'] ?? 0) ?></strong> · 글 <strong><?= (int) ($postCount ?? 0) ?></strong> · 댓글 <strong><?= (int) ($commentCount ?? 0) ?></strong></p>
      </div>
    </div>
    <?php if ($brandRows !== []) : ?>
      <div class="profile-brands">
        <span class="profile-brands__k">자주 태운 브랜드 태그</span>
        <div class="profile-brands__pills">
          <?php foreach ($brandRows as $br) : ?>
            <span class="profile-brand-pill"><?= e((string) ($br['vehicle_brand'] ?? '')) ?> <small><?= (int) ($br['n'] ?? 0) ?></small></span>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>
  </div>

  <div class="profile-split">
    <section class="panel profile-block">
      <h2 class="profile-block__h">최근 글</h2>
      <?php if ($recentPosts === []) : ?>
        <p class="muted">아직 글이 없습니다.</p>
      <?php else : ?>
        <ul class="thread-feed thread-feed--portal thread-feed--zebra forum-thread-feed">
          <?php foreach ($recentPosts as $p) : ?>
            <?php view('partials/home_thread_row.php', ['p' => $p, 'pill' => null, 'rank' => null, 'heatMode' => 'tight', 'hideBoard' => false]); ?>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </section>
    <section class="panel profile-block">
      <h2 class="profile-block__h">Recent comments</h2>
      <?php if ($recentComments === []) : ?>
        <p class="muted">댓글 기록이 없습니다.</p>
      <?php else : ?>
        <ul class="profile-comment-history">
          <?php foreach ($recentComments as $rc) : ?>
            <li>
              <a href="<?= e(post_url((int) ($rc['post_id'] ?? 0), (string) ($rc['post_slug'] ?? ''))) ?>#c<?= (int) ($rc['id'] ?? 0) ?>">
                <span class="profile-ch__on"><?= e(mb_substr((string) ($rc['post_title'] ?? ''), 0, 36)) ?><?= mb_strlen((string) ($rc['post_title'] ?? '')) > 36 ? '…' : '' ?></span>
                <span class="profile-ch__b"><?= e(mb_substr((string) ($rc['content'] ?? ''), 0, 72)) ?><?= mb_strlen((string) ($rc['content'] ?? '')) > 72 ? '…' : '' ?></span>
                <span class="profile-ch__m"><?= e(relative_time((string) ($rc['created_at'] ?? ''))) ?> · ▲<?= (int) ($rc['like_count'] ?? 0) ?></span>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </section>
  </div>
</div>
