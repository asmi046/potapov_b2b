<?php
/** @var array $project */
?>
<section class="section project" id="project">
  <div class="project-text">
    <span class="label"><?= e($project['label']) ?></span>
    <h2 class="h2"><?= e($project['title']) ?></h2>
    <p class="lead"><?= e($project['lead']) ?></p>

    <div class="dates">
      <?php foreach ($project['dates'] as $item): ?>
      <div class="date">
        <span class="date-value"><?= e($item['date']) ?></span>
        <span class="date-label"><?= e($item['label']) ?></span>
      </div>
      <?php endforeach; ?>
    </div>

    <div class="project-cta">
      <a href="<?= e($project['cta']['href']) ?>" class="btn btn-primary" target="_blank" rel="noopener"><?= e($project['cta']['title']) ?></a>
      <span class="note"><?= e($project['note']) ?></span>
    </div>
  </div>

  <a href="<?= e($project['cta']['href']) ?>" class="factcheck" target="_blank" rel="noopener"
     aria-label="Открыть сайт <?= e($project['shot']['domain']) ?>">
    <div class="factcheck-bar">
      <span class="factcheck-dots" aria-hidden="true"><i></i><i></i><i></i></span>
      <span class="factcheck-domain"><?= e($project['shot']['domain']) ?></span>
      <span class="factcheck-badge">ФАКТ-ЧЕК ↗</span>
    </div>
    <img src="/assets/img/<?= e($project['shot']['img']) ?>-960.webp"
         srcset="/assets/img/<?= e($project['shot']['img']) ?>-640.webp 640w, /assets/img/<?= e($project['shot']['img']) ?>-960.webp 960w, /assets/img/<?= e($project['shot']['img']) ?>-1600.webp 1600w"
         sizes="(max-width: 900px) 100vw, 50vw"
         alt="Страница конференции: Александр Потапов — ведущий конференции"
         loading="lazy" decoding="async">
  </a>
</section>
