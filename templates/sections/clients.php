<?php
/** @var array $clients */
?>
<section class="section clients" id="clients">
  <div class="section-head">
    <h2 class="h2"><?= e($clients['title']) ?></h2>
    <span class="label"><?= e($clients['label']) ?></span>
  </div>

  <div class="clients-shot">
    <?= picture(
        $clients['shot']['img'],
        $clients['shot']['alt'],
        '100vw',
        'clients-img',
        'position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:' . $clients['shot']['pos']
    ) ?>
  </div>

  <div class="marquee">
    <div class="marquee-track">
      <div class="marquee-set">
        <?php foreach ($clients['logos'] as $logo): ?>
        <div class="marquee-item">
          <img src="/assets/img/clients/<?= e($logo['file']) ?>.webp" alt="<?= e($logo['alt']) ?>"
               height="<?= (int) $logo['h'] ?>" loading="lazy" decoding="async">
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
