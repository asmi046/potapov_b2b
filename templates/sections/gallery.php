<?php
/** @var array $gallery */
$slides = $gallery['slides'];
?>
<section class="gallery" id="gallery" aria-roledescription="карусель" aria-label="Фото с мероприятий">
  <?php foreach ($slides as $i => $slide): ?>
  <img src="/assets/img/<?= e($slide['img']) ?>-960.webp"
       srcset="/assets/img/<?= e($slide['img']) ?>-640.webp 640w, /assets/img/<?= e($slide['img']) ?>-960.webp 960w, /assets/img/<?= e($slide['img']) ?>-1600.webp 1600w"
       sizes="100vw"
       alt="<?= e($slide['alt']) ?>"
       class="gallery-slide<?= $i === 0 ? ' on' : '' ?>"
       style="object-position:<?= e($slide['pos']) ?>"
       <?= $i === 0 ? 'fetchpriority="high"' : 'loading="lazy"' ?>
       decoding="async">
  <?php endforeach; ?>

  <div class="gallery-overlay" aria-hidden="true"></div>

  <div class="gallery-inner">
    <p class="gallery-caption"><?= e($gallery['caption']) ?></p>

    <div class="gallery-controls">
      <span class="gallery-counter" aria-live="polite">
        <span data-slide-current>01</span> / <?= str_pad((string) count($slides), 2, '0', STR_PAD_LEFT) ?>
      </span>

      <div class="gallery-dots" role="tablist" aria-label="Выбор фото">
        <?php foreach ($slides as $i => $slide): ?>
        <button type="button" class="gallery-dot" data-slide-to="<?= $i ?>" role="tab"
                aria-label="Фото <?= $i + 1 ?>" aria-selected="<?= $i === 0 ? 'true' : 'false' ?>"></button>
        <?php endforeach; ?>
      </div>

      <button type="button" class="gallery-btn" data-slide-prev aria-label="Предыдущее фото">←</button>
      <button type="button" class="gallery-btn" data-slide-next aria-label="Следующее фото">→</button>
    </div>
  </div>
</section>
