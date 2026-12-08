<?php
/** @var array $tv */
?>
<section class="section tv" id="tv">
  <div class="tv-media">
    <div class="tv-photo tv-photo-tall">
      <?= picture('tv-glasses', 'Александр Потапов', '(max-width: 900px) 100vw, 38vw', 'tv-img', 'position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:62% 40%') ?>
    </div>
    <div class="tv-photo tv-photo-square">
      <?= picture('tv-squat', 'Александр Потапов', '(max-width: 900px) 100vw, 38vw', 'tv-img', 'position:absolute;top:-8%;left:-30%;width:160%;height:116%;object-fit:cover;object-position:46% 52%') ?>
    </div>
  </div>

  <div class="tv-text">
    <span class="label"><?= e($tv['label']) ?></span>
    <h2 class="h2"><?= e($tv['title']) ?></h2>
    <p class="lead"><?= e($tv['lead']) ?></p>

    <div class="tv-rows">
      <?php foreach ($tv['rows'] as $row): ?>
      <div class="tv-row">
        <span class="tv-k"><?= e($row['k']) ?></span>

        <div class="tv-body">
          <span class="tv-t"><?= e($row['t']) ?></span>
          <span class="tv-d"><?= e($row['d']) ?></span>

          <?php if (!empty($row['awards'])): ?>
          <div class="awards">
            <?php foreach ($row['awards'] as $award): ?>
              <?php if (!empty($award['href'])): ?>
              <a href="<?= e($award['href']) ?>" class="award" target="_blank" rel="noopener">
                <span class="award-text">
                  <span class="award-name"><?= e($award['name']) ?></span>
                  <span class="award-meta"><?= e($award['meta']) ?></span>
                </span>
                <span class="award-link">Факт-чек ↗</span>
              </a>
              <?php else: ?>
              <div class="award award-plain">
                <span class="award-text">
                  <span class="award-name"><?= e($award['name']) ?></span>
                  <span class="award-meta"><?= e($award['meta']) ?></span>
                </span>
              </div>
              <?php endif; ?>
            <?php endforeach; ?>
          </div>
          <?php endif; ?>

          <?php if (!empty($row['project'])): ?>
          <div class="project-block">
            <span class="project-title"><?= e($row['project']['title']) ?></span>
            <span class="project-lead"><?= e($row['project']['lead']) ?></span>
            <details class="accordion">
              <summary>
                <span class="accordion-icon" aria-hidden="true">+</span>О проекте
              </summary>
              <p class="accordion-text"><?= e($row['project']['text']) ?></p>
            </details>
          </div>
          <?php endif; ?>

          <?php if (!empty($row['frame'])): ?>
          <button type="button" class="frame-btn" data-modal-open="frame">
            <img src="/assets/img/russia1.webp" alt="Россия-1" width="480" height="111" loading="lazy" decoding="async">
            <span>Кадр из эфира →</span>
          </button>
          <?php endif; ?>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
