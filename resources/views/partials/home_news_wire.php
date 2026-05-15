<?php
/** @var list<array{headline:string,path:string,badge:string,heat:int}> $newsWireItems */
$newsWireItems = $newsWireItems ?? [];
if ($newsWireItems === []) {
    return;
}
$doubled = array_merge($newsWireItems, $newsWireItems);
?>
<section class="news-wire news-wire--dense" aria-label="이슈 와이어">
  <div class="news-wire__track-wrap">
    <div class="news-wire__track" role="list">
      <?php foreach ($doubled as $row) : ?>
        <a class="news-wire__item" role="listitem" href="<?= e(BASE_URL . (string) $row['path']) ?>">
          <span class="news-wire__badge"><?= e((string) $row['badge']) ?></span>
          <span class="news-wire__line"><?= e((string) $row['headline']) ?></span>
          <span class="news-wire__heat" aria-hidden="true"><?= (int) $row['heat'] ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
