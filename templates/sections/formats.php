<?php
/** @var array $formats */
?>
<section class="section formats" id="formats">
  <div class="section-head">
    <h2 class="h2"><?= e($formats['title']) ?></h2>
    <span class="label"><?= e($formats['label']) ?></span>
  </div>

  <div class="formats-list">
    <?php foreach ($formats['items'] as $item): ?>
    <div class="format-row">
      <div class="format-head">
        <span class="format-n"><?= e($item['n']) ?></span>
        <span class="format-title"><?= e($item['t']) ?></span>
      </div>
      <p class="format-text"><?= e($item['d']) ?></p>
    </div>
    <?php endforeach; ?>
  </div>
</section>
