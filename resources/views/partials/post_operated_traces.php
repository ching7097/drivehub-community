<?php
/** @var array<string,int> $reportStats */
/** @var string $communityNotice */
/** @var string $communityEvents */
$reportStats = $reportStats ?? ['open' => 0, 'reviewed' => 0, 'dismissed' => 0];
$communityNotice = $communityNotice ?? '';
$communityEvents = $communityEvents ?? '';
?>
<section class="post-operated-traces" aria-label="운영·신고·이벤트 흔적">
  <header class="post-operated-traces__head">
    <span class="post-operated-traces__k">Moderation</span>
    <span class="post-operated-traces__pill">신고 큐 <?= (int) ($reportStats['open'] ?? 0) ?> · 처리 <?= (int) ($reportStats['reviewed'] ?? 0) ?></span>
  </header>
  <?php if (trim($communityNotice) !== '') : ?>
    <div class="post-operated-traces__block post-operated-traces__block--notice">
      <strong>공지</strong>
      <div class="post-operated-traces__body"><?= nl2br(e($communityNotice)) ?></div>
    </div>
  <?php endif; ?>
  <?php if (trim($communityEvents) !== '') : ?>
    <div class="post-operated-traces__block post-operated-traces__block--events">
      <strong>지난 이벤트 / 캠페인 흔적</strong>
      <div class="post-operated-traces__body"><?= nl2br(e($communityEvents)) ?></div>
    </div>
  <?php endif; ?>
  <?php if (trim($communityNotice) === '' && trim($communityEvents) === '') : ?>
    <p class="post-operated-traces__fine">Run <code>php database/scripts/seed_massive_demo.php</code> on a demo database to populate notices, events, and sample reports.</p>
  <?php endif; ?>
  <p class="post-operated-traces__fine">Reports are reviewed by moderators. Harassment and spam may lead to warnings or suspensions.</p>
</section>
