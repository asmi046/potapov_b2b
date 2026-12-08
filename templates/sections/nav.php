<?php
/** @var array $nav */
$owner = config('owner');
?>
<header class="site-header">
  <div class="header-inner">
    <a href="#top" class="brand" aria-label="<?= e($owner['name']) ?>" title="<?= e($owner['name']) ?>">
      <?= brand_mark("24px") ?>
    </a>

    <nav class="nav" id="site-nav" aria-label="Основная навигация">
      <?php foreach ($nav as $item): ?>
      <a href="<?= e($item['href']) ?>"><?= e($item['title']) ?></a>
      <?php endforeach; ?>
      <button type="button" class="live-btn nav-live" data-modal-open="reel">
        <span class="live-dot" aria-hidden="true"></span>Смотри промо
      </button>
      <a href="#contact" class="nav-cta">Проверить дату</a>
    </nav>

    <button type="button" class="live-btn header-live" data-modal-open="reel">
      <span class="live-dot" aria-hidden="true"></span>Смотри промо
    </button>
    <a href="#contact" class="nav-cta header-cta">Проверить дату</a>

    <button type="button" class="burger" data-menu-toggle aria-expanded="false" aria-controls="site-nav" aria-label="Открыть меню">
      <span></span><span></span>
    </button>
  </div>
</header>
