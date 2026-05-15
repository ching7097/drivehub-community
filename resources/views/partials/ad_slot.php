<?php
/** @var string $slot */
$ads = Advertisement::forSlot($slot);
$client = SiteSetting::get('adsense_client', '');
$hSlot = SiteSetting::get('adsense_slot_' . $slot, '');
?>
<div class="ad-region ad-<?= e($slot) ?>" data-slot="<?= e($slot) ?>">
  <?php foreach ($ads as $ad) : ?>
    <div class="direct-ad">
      <?php if (!empty($ad['link_url']) && !empty($ad['image_path'])) : ?>
        <a href="<?= e($ad['link_url']) ?>" rel="sponsored noopener" target="_blank">
          <img src="<?= e(BASE_URL . '/' . ltrim((string) $ad['image_path'], '/')) ?>" alt="<?= e((string) ($ad['title'] ?? '')) ?>" loading="lazy">
        </a>
      <?php elseif (!empty($ad['html'])) : ?>
        <?= $ad['html'] ?>
      <?php endif; ?>
    </div>
  <?php endforeach; ?>
  <?php if ($client && $hSlot && $slot === 'header') : ?>
    <div class="adsense-placeholder">
      <ins class="adsbygoogle" style="display:block" data-ad-client="<?= e($client) ?>" data-ad-slot="<?= e($hSlot) ?>" data-ad-format="auto"></ins>
    </div>
  <?php endif; ?>
  <?php if ($client && $hSlot && $slot === 'mobile_footer') : ?>
    <div class="adsense-placeholder adsense-placeholder--mobile">
      <ins class="adsbygoogle" style="display:block" data-ad-client="<?= e($client) ?>" data-ad-slot="<?= e($hSlot) ?>" data-ad-format="horizontal" data-full-width-responsive="true"></ins>
    </div>
  <?php endif; ?>
</div>
