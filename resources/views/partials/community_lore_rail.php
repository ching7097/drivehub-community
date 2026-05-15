<?php
/** @var list<string> $lines */
$lines = $lines ?? [];
if ($lines === []) {
    return;
}
?>
<section class="lore-rail" aria-label="커뮤니티 기억">
  <header class="lore-rail__head">
    <span class="lore-rail__k">Community notes</span>
  </header>
  <ul class="lore-rail__list">
    <?php foreach ($lines as $ln) : ?>
      <li class="lore-rail__li"><?= e($ln) ?></li>
    <?php endforeach; ?>
  </ul>
</section>
