<?php
/** @var list<array<string,mixed>> $octetBrand */
/** @var list<array<string,mixed>> $octetDashcam */
/** @var list<array<string,mixed>> $octetScam */
/** @var list<array<string,mixed>> $octetTune */
$octetBrand = $octetBrand ?? [];
$octetDashcam = $octetDashcam ?? [];
$octetScam = $octetScam ?? [];
$octetTune = $octetTune ?? [];
$cols = [
    ['k' => '브랜드전', 'rows' => $octetBrand],
    ['k' => '블박·사고', 'rows' => $octetDashcam],
    ['k' => '중고·분노', 'rows' => $octetScam],
    ['k' => '튜닝·flex', 'rows' => $octetTune],
];
?>
<section class="home-octet" aria-label="병렬 피드">
  <div class="home-octet__grid">
    <?php foreach ($cols as $col) : ?>
      <div class="home-octet__col">
        <header class="home-octet__head">
          <h3 class="home-octet__h"><?= e($col['k']) ?></h3>
        </header>
        <ul class="home-octet__list">
          <?php foreach ($col['rows'] as $p) : ?>
            <li>
              <a class="home-octet__a" href="<?= e(post_url((int) $p['id'], (string) $p['slug'])) ?>">
                <span class="home-octet__t"><?= e((string) ($p['title'] ?? '')) ?></span>
                <span class="home-octet__m"><?= (int) ($p['comment_count'] ?? 0) ?>댓 · <?= number_format((int) ($p['view_count'] ?? 0)) ?></span>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endforeach; ?>
  </div>
</section>
