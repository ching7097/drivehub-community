<?php
/** @var list<array<string,mixed>> $weeklyBest */
/** @var list<array<string,mixed>> $hotDebatesSlice */
$weeklyBest = $weeklyBest ?? [];
$hotDebatesSlice = $hotDebatesSlice ?? [];
?>
<nav class="home-belts" aria-label="빠른 레인">
  <a class="home-belt home-belt--week" href="<?= e(BASE_URL) ?>/best.php">
    <span class="home-belt__k">7일 베스트</span>
    <span class="home-belt__v"><?= $weeklyBest !== [] ? e(mb_substr((string) ($weeklyBest[0]['title'] ?? ''), 0, 28)) : '스레드' ?></span>
  </a>
  <a class="home-belt home-belt--war" href="<?= e(BASE_URL) ?>/hot.php">
    <span class="home-belt__k">Trending</span>
    <span class="home-belt__v"><?= $hotDebatesSlice !== [] ? e(mb_substr((string) ($hotDebatesSlice[0]['title'] ?? ''), 0, 28)) : 'HOT 보기' ?></span>
  </a>
  <a class="home-belt" href="<?= e(hub_topic_url('maintenance-costs')) ?>">
    <span class="home-belt__k">정비·영수증</span>
    <span class="home-belt__v">견적 비교 레인</span>
  </a>
  <a class="home-belt" href="<?= e(hub_topic_url('insurance-rage')) ?>">
    <span class="home-belt__k">보험·분쟁</span>
    <span class="home-belt__v">통화·과실</span>
  </a>
  <a class="home-belt" href="<?= e(hub_topic_url('ev-charging-wars')) ?>">
    <span class="home-belt__k">EV·충전</span>
    <span class="home-belt__v">대기·에티켓</span>
  </a>
  <a class="home-belt" href="<?= e(hub_topic_url('dashcam-justice')) ?>">
    <span class="home-belt__k">블박·사고</span>
    <span class="home-belt__v">과실 각도</span>
  </a>
</nav>
