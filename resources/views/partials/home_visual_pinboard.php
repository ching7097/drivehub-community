<?php
/** @var list<array<string,mixed>> $pins */
$pins = $pins ?? [];
if ($pins === []) {
    return;
}
?>
<section class="home-pinboard" aria-labelledby="pinboard-h">
  <header class="home-pinboard__head">
    <h2 id="pinboard-h" class="home-pinboard__title">Visual stories</h2>
    <p class="home-pinboard__sub">Tuning, EV, interiors, road trips — image-first picks from the community.</p>
  </header>
  <div class="home-pinboard__grid">
    <?php foreach ($pins as $pi => $pin) : ?>
      <?php
        $tall = ($pi % 7 === 1);
        $wide = ($pi % 9 === 4);
      ?>
      <a class="home-pin<?= $tall ? ' home-pin--tall' : '' ?><?= $wide ? ' home-pin--wide' : '' ?>"
         href="<?= e(post_url((int) $pin['id'], (string) ($pin['slug'] ?? ''))) ?>">
        <img src="<?= e(post_display_thumb_url($pin)) ?>" alt="" loading="lazy" width="480" height="320">
        <span class="home-pin__cap">
          <span class="home-pin__t"><?= e(mb_substr((string) ($pin['title'] ?? ''), 0, 64)) ?><?= mb_strlen((string) ($pin['title'] ?? '')) > 64 ? '…' : '' ?></span>
          <span class="home-pin__m"><?= e((string) ($pin['category_name'] ?? '')) ?> · <?= (int) ($pin['comment_count'] ?? 0) ?> · <?= number_format((int) ($pin['view_count'] ?? 0)) ?></span>
        </span>
      </a>
    <?php endforeach; ?>
  </div>
</section>
