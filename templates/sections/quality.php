<?php
/** @var array $quality */
?>
<section class="section quality" id="quality">
  <div class="quality-text">
    <span class="label"><?= e($quality['label']) ?></span>
    <h2 class="h2"><?= e($quality['title']) ?></h2>
    <p class="lead"><?= e($quality['lead']) ?></p>

    <details class="accordion accordion-box">
      <summary>
        <span class="accordion-title"><?= e($quality['accordion']['title']) ?></span>
        <span class="accordion-icon" aria-hidden="true">+</span>
      </summary>
      <p class="accordion-text"><?= e($quality['accordion']['text']) ?></p>
    </details>

    <a href="<?= e($quality['link']['href']) ?>" class="text-link" target="_blank" rel="noopener"><?= e($quality['link']['title']) ?></a>
  </div>

  <a href="<?= e($quality['link']['href']) ?>" class="factcheck" target="_blank" rel="noopener"
     aria-label="Открыть каталог <?= e($quality['shot']['domain']) ?>">
    <div class="factcheck-bar">
      <span class="factcheck-dots" aria-hidden="true"><i></i><i></i><i></i></span>
      <span class="factcheck-domain"><?= e($quality['shot']['domain']) ?></span>
      <span class="factcheck-badge">ФАКТ-ЧЕК ↗</span>
    </div>
    <img src="/assets/img/<?= e($quality['shot']['img']) ?>-960.webp"
         srcset="/assets/img/<?= e($quality['shot']['img']) ?>-640.webp 640w, /assets/img/<?= e($quality['shot']['img']) ?>-960.webp 960w, /assets/img/<?= e($quality['shot']['img']) ?>-1600.webp 1600w"
         sizes="(max-width: 900px) 100vw, 50vw"
         alt="Каталог EV.TALENT: карточка Александра Потапова"
         loading="lazy" decoding="async">
  </a>
</section>
