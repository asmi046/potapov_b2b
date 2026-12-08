<?php
/** @var array $approach */
?>
<section class="section approach" id="approach">
  <div class="label-row">
    <span class="label"><?= e($approach['label_left']) ?></span>
    <span class="label-line" aria-hidden="true"></span>
    <span class="label"><?= e($approach['label_right']) ?></span>
  </div>

  <div class="approach-head">
    <h2 class="h2"><?= e($approach['title']) ?></h2>
    <p class="lead"><?= e($approach['lead']) ?></p>
  </div>

  <div class="cards">
    <?php foreach ($approach['promises'] as $promise): ?>
    <article class="card">
      <span class="card-n"><?= e($promise['n']) ?></span>
      <h3 class="card-title"><?= e($promise['t']) ?></h3>
      <p class="card-text"><?= e($promise['d']) ?></p>
    </article>
    <?php endforeach; ?>
  </div>
</section>
