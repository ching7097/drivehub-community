<?php
/** @var list<string> $debateBannerTopics */
$topics = $debateBannerTopics ?? [];
if ($topics === []) {
    return;
}
$doubled = array_merge($topics, $topics);
?>
<div class="home-debate-banner" role="presentation" aria-hidden="true">
  <div class="home-debate-banner__glow"></div>
  <div class="home-debate-banner__track">
    <?php foreach ($doubled as $t) : ?>
      <span class="home-debate-banner__pill"><?= e((string) $t) ?></span>
    <?php endforeach; ?>
  </div>
</div>
