<?php
/** @var list<string> $storyTickerLines */
/** @var list<string> $chaosTickerLines */
$lines = $storyTickerLines ?? $chaosTickerLines ?? [];
if ($lines === []) {
    return;
}
$doubled = array_merge($lines, $lines);
?>
<div class="chaos-ticker-wrap" aria-label="Community story picks">
  <div class="chaos-ticker" role="presentation">
    <div class="chaos-ticker__track">
      <?php foreach ($doubled as $line) : ?>
        <span class="chaos-ticker__item"><?= e((string) $line) ?></span>
      <?php endforeach; ?>
    </div>
  </div>
</div>
