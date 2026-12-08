<?php
/** @var array $kit */
?>
<!--
<section class="section kit" id="kit">
  <div class="kit-bg" aria-hidden="true">
    <?= picture(
        'audience-rows',
        '',
        '100vw',
        'kit-img',
        'position:absolute;inset:-40px;width:calc(100% + 80px);height:calc(100% + 80px);object-fit:cover;object-position:50% 45%;filter:blur(4px) grayscale(.35) brightness(.72)'
    ) ?>
  </div>

  <div class="kit-inner">
    <div class="kit-text">
      <span class="label label-light"><?= e($kit['label']) ?></span>
      <h2 class="h2"><?= e($kit['title']) ?></h2>
      <p class="lead"><?= e($kit['lead']) ?></p>
    </div>

    <div class="kit-list">
      <?php foreach ($kit['items'] as $item): ?>
      <div class="kit-item">
        <span class="kit-item-title"><?= e($item['t']) ?></span>
        <span class="kit-item-num"><?= e($item['m']) ?></span>
      </div>
      <?php endforeach; ?>

      <div class="kit-cta">
        <a href="<?= e($kit['cta']['href']) ?>" class="btn btn-primary"><?= e($kit['cta']['title']) ?></a>
        <a href="<?= e($kit['cta_secondary']['href']) ?>" class="text-link text-link-light" target="_blank" rel="noopener"><?= e($kit['cta_secondary']['title']) ?></a>
      </div>
    </div>
  </div>
</section>
-->

<section class="section promo" id="promo">
  <div class="promo-frame">
    <iframe src="https://kinescope.io/embed/nSQvt1pT1mr6niDfq7Eskt"
            title="Промо Александра Потапова"
            allow="autoplay; fullscreen; picture-in-picture; encrypted-media; gyroscope; accelerometer; clipboard-write; screen-wake-lock"
            allowfullscreen="true" loading="lazy"></iframe>
  </div>
</section>
