<?php
/** @var array $hero */
?>
<section class="hero">
  <div class="hero-text">
    <span class="eyebrow"><?= e($hero['eyebrow']) ?></span>

    <h1 class="hero-title"><?= e($hero['title'][0]) ?><br><?= e($hero['title'][1]) ?></h1>

    <p class="hero-lead"><?= e($hero['lead']) ?></p>

    <div class="hero-cta">
      <a href="<?= e($hero['cta']['href']) ?>" class="btn btn-primary"><?= e($hero['cta']['title']) ?></a>
      <a href="<?= e($hero['cta_secondary']['href']) ?>" class="btn btn-ghost"><?= e($hero['cta_secondary']['title']) ?></a>
    </div>

    <div class="stats">
      <?php foreach ($hero['stats'] as $stat): ?>
      <div class="stat">
        <?php if (!empty($stat['logo'])): ?>
        <div class="stat-with-logo">
          <img src="/assets/img/<?= e($stat['logo']) ?>.webp" alt="<?= e($stat['logo_alt']) ?>" width="96" height="96" class="stat-logo" loading="lazy" decoding="async">
          <div class="stat-text">
            <span class="stat-value"><?= e($stat['value']) ?></span>
            <span class="stat-label"><?= e($stat['label']) ?></span>
          </div>
        </div>
        <?php else: ?>
        <span class="stat-value"><?= e($stat['value']) ?></span>
        <span class="stat-label"><?= e($stat['label']) ?></span>
        <?php endif; ?>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="hero-media">
    <!-- Герой отдаётся исходным файлом, без конвертации и ресайза. -->
    <img class="hero-photo"
         src="/assets/img/<?= e($hero['photos']['gesture']) ?>.jpg"
         width="2560" height="1707"
         alt="Александр Потапов на сцене"
         style="position:absolute;top:0;left:-18%;width:118%;height:100%;object-fit:cover;object-position:46% 30%"
         fetchpriority="high" decoding="async">
    <div class="hero-fade" aria-hidden="true"></div>
  </div>
</section>
