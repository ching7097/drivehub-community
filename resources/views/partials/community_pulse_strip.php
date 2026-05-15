<?php
/** @var string $variant post|board|global */
/** @var array<string,int|string> $pulse */
$variant = $variant ?? 'global';
$pulse = $pulse ?? [];
?>
<div class="pulse-strip pulse-strip--<?= e((string) $variant) ?>" role="status" aria-label="활동 감지">
  <?php if ($variant === 'post') : ?>
    <span class="pulse-strip__item"><span class="pulse-dot pulse-dot--xs" aria-hidden="true"></span> 지금 <strong><?= (int) ($pulse['viewers'] ?? 0) ?>명</strong> 뷰 중</span>
    <span class="pulse-strip__item">최근 1h 댓글 <strong><?= (int) ($pulse['recent_1h'] ?? 0) ?></strong></span>
    <span class="pulse-strip__item pulse-strip__tag"><?= e((string) ($pulse['spike'] ?? '')) ?></span>
  <?php elseif ($variant === 'board') : ?>
    <span class="pulse-strip__item"><strong><?= e((string) ($pulse['board_label'] ?? '')) ?></strong> 판</span>
    <span class="pulse-strip__item">접속감 <strong><?= number_format((int) ($pulse['online_here'] ?? 0)) ?></strong></span>
    <span class="pulse-strip__item pulse-strip__tag"><?= e((string) ($pulse['hot_tag'] ?? '')) ?></span>
  <?php else : ?>
    <span class="pulse-strip__item">주변 <strong><?= number_format((int) ($pulse['online'] ?? 0)) ?></strong> 근처 활동</span>
    <span class="pulse-strip__item"><strong><?= (int) ($pulse['boards'] ?? 0) ?></strong> 개 판 가동</span>
    <span class="pulse-strip__item pulse-strip__tag"><?= e((string) ($pulse['spike'] ?? '')) ?></span>
  <?php endif; ?>
</div>
