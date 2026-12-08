<?php
/**
 * Медиакит: 5 страниц A4, печать в PDF через window.print().
 * Разметка рассчитана под реальный лист 210×297 мм без полей.
 */
$mk = require __DIR__ . '/../app/content.php';
$mk = $mk['mediakit'];
$owner = config('owner');
$site = config('site');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Медиакит — <?= e($owner['name']) ?> · <?= e($site['title']) ?></title>
<meta name="description" content="Медиакит ведущего: биография, форматы и стоимость, награды с факт-чеком, контакты. Печатается в PDF одной кнопкой.">
<link rel="canonical" href="<?= e($site['url']) ?>/mediakit">
<meta property="og:type" content="article">
<meta property="og:title" content="Медиакит — <?= e($owner['name']) ?>">
<meta property="og:description" content="Форматы, стоимость, награды с факт-чеком и контакты. PDF в один клик.">
<meta property="og:url" content="<?= e($site['url']) ?>/mediakit">
<meta property="og:image" content="<?= e($site['url']) ?>/assets/img/hero-gesture-1600.webp">
<link rel="icon" href="/assets/img/favicon.svg" type="image/svg+xml">
<link rel="apple-touch-icon" href="/assets/img/apple-touch-icon.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Golos+Text:wght@400;500;600;700&family=JetBrains+Mono:wght@500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/assets/css/mediakit.css">
</head>
<body class="mk-body">

<div class="mk-toolbar">
  <div class="mk-toolbar-inner">
    <span class="mk-toolbar-title">Медиакит · <?= e($owner['name']) ?></span>
    <span class="mk-toolbar-hint">В окне печати выберите «Сохранить как PDF»</span>
    <a href="/" class="mk-toolbar-back">← На сайт</a>
    <button type="button" class="mk-toolbar-btn" onclick="window.print()">Скачать PDF</button>
  </div>
</div>

<main class="mk-pages">

  <!-- 01 Обложка -->
  <section class="mk-page mk-cover">
    <img class="mk-cover-photo" src="/assets/img/hero-gesture-960.webp"
         srcset="/assets/img/hero-gesture-640.webp 640w, /assets/img/hero-gesture-960.webp 960w, /assets/img/hero-gesture-1600.webp 1600w"
         sizes="210mm" alt="Александр Потапов" loading="eager" fetchpriority="high">
    <div class="mk-cover-shade"></div>

    <div class="mk-cover-top">
      <div class="mk-cover-mark"><?= brand_mark("7mm") ?></div>
      <span class="mk-kicker"><?= e($mk['edition']) ?></span>
    </div>

    <div class="mk-cover-bottom">
      <span class="mk-kicker mk-kicker-soft"><?= e($mk['eyebrow']) ?></span>
      <h1 class="mk-cover-title">Александр<br>Потапов</h1>
      <p class="mk-cover-lead"><?= e($mk['lead']) ?></p>
    </div>
  </section>

  <!-- 02 Биография -->
  <section class="mk-page">
    <div class="mk-pad">
      <div class="mk-head">
        <span>01 — БИОГРАФИЯ</span>
        <span>А. ПОТАПОВ</span>
      </div>

      <div class="mk-bio">
        <div class="mk-bio-photo">
          <img src="/assets/img/mk-lens-640.webp"
               srcset="/assets/img/mk-lens-640.webp 640w, /assets/img/mk-lens-960.webp 960w, /assets/img/mk-lens-1600.webp 1600w"
               sizes="62mm" alt="Александр Потапов" loading="lazy">
        </div>
        <div class="mk-bio-text">
          <h2 class="mk-h2">Модератор, который ведёт разговор</h2>
          <p class="mk-p"><?= e($mk['bio_about']) ?></p>
          <p class="mk-p"><?= e($mk['bio_more']) ?></p>
        </div>
      </div>

      <div class="mk-stats">
        <?php foreach ($mk['stats'] as $stat): ?>
        <div class="mk-stat">
          <span class="mk-stat-v"><?= e($stat['v']) ?></span>
          <span class="mk-stat-d"><?= e($stat['d']) ?></span>
        </div>
        <?php endforeach; ?>
      </div>

      <div class="mk-rows">
        <?php foreach ($mk['bio_rows'] as $row): ?>
        <div class="mk-row">
          <span class="mk-row-k"><?= e($row['k']) ?></span>
          <span class="mk-row-body">
            <span class="mk-row-t"><?= e($row['t']) ?></span>
            <span class="mk-row-d"><?= e($row['d']) ?></span>
          </span>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 03 Форматы -->
  <section class="mk-page mk-flex">
    <div class="mk-band">
      <img src="/assets/img/mk-audience-mic-960.webp"
           srcset="/assets/img/mk-audience-mic-640.webp 640w, /assets/img/mk-audience-mic-960.webp 960w, /assets/img/mk-audience-mic-1600.webp 1600w"
           sizes="210mm" alt="Александр Потапов с микрофоном в зале" loading="lazy">
      <div class="mk-band-shade"></div>
      <span class="mk-band-label">02 — ФОРМАТЫ</span>
    </div>

    <div class="mk-pad mk-pad-tight mk-grow">
      <h2 class="mk-h2"><?= e($mk['formats_title']) ?></h2>

      <div class="mk-formats">
        <?php foreach ($mk['formats'] as $item): ?>
        <div class="mk-format">
          <span class="mk-format-t"><?= e($item['t']) ?></span>
          <span class="mk-format-d"><?= e($item['d']) ?></span>
        </div>
        <?php endforeach; ?>
      </div>

      <div class="mk-price">
        <div>
          <span class="mk-kicker"><?= e($mk['price']['label']) ?></span>
          <span class="mk-price-v"><?= e($mk['price']['value']) ?></span>
        </div>
        <span class="mk-price-note"><?= e($mk['price']['note']) ?></span>
      </div>
    </div>
  </section>

  <!-- 04 Награды -->
  <section class="mk-page">
    <div class="mk-pad mk-col">
      <div class="mk-head">
        <span>03 — НАГРАДЫ И ФАКТ-ЧЕК</span>
        <span>А. ПОТАПОВ</span>
      </div>

      <h2 class="mk-h2"><?= e($mk['awards_title']) ?></h2>
      <p class="mk-p mk-awards-lead"><?= e($mk['awards_lead']) ?></p>

      <div class="mk-awards">
        <?php foreach ($mk['awards'] as $award): ?>
        <div class="mk-award">
          <span class="mk-award-body">
            <span class="mk-award-k"><?= e($award['k']) ?></span>
            <span class="mk-award-t"><?= e($award['t']) ?></span>
            <?php if (!empty($award['d'])): ?>
            <span class="mk-award-d"><?= e($award['d']) ?></span>
            <?php endif; ?>
          </span>
          <?php if (!empty($award['qr'])): ?>
          <span class="mk-qr">
            <img src="/assets/img/qr/<?= e($award['qr']) ?>.webp" alt="QR-код на подтверждение" loading="lazy">
          </span>
          <?php endif; ?>
        </div>
        <?php endforeach; ?>
      </div>

      <div class="mk-fill-photo">
        <img src="/assets/img/stage-audience-960.webp"
             srcset="/assets/img/stage-audience-640.webp 640w, /assets/img/stage-audience-960.webp 960w, /assets/img/stage-audience-1600.webp 1600w"
             sizes="182mm" alt="Александр Потапов ведёт мероприятие" loading="lazy">
      </div>
    </div>
  </section>

  <!-- 05 Как работаем -->
  <section class="mk-page mk-flex">
    <div class="mk-grid-photos">
      <img src="/assets/img/mk-stage-point-960.webp" alt="Александр Потапов на сцене конференции" loading="lazy">
      <img src="/assets/img/stage-guest-mic-960.webp" alt="Александр Потапов передаёт микрофон гостье" loading="lazy">
      <img src="/assets/img/mk-napkins-960.webp" alt="Александр Потапов заводит зал" loading="lazy">
      <img src="/assets/img/stage-interview-960.webp" alt="Александр Потапов берёт интервью у гостей" loading="lazy">
      <span class="mk-grid-label">04 — КАК РАБОТАЕМ</span>
    </div>

    <div class="mk-pad mk-grow">
      <h2 class="mk-h2">Проверить дату</h2>

      <div class="mk-steps">
        <?php foreach ($mk['steps'] as $step): ?>
        <div class="mk-step">
          <span class="mk-step-n"><?= e($step['n']) ?></span>
          <span class="mk-step-t"><?= e($step['t']) ?></span>
          <span class="mk-step-d"><?= e($step['d']) ?></span>
        </div>
        <?php endforeach; ?>
      </div>

      <div class="mk-bottom">
        <div class="mk-contacts">
          <a href="<?= e($owner['telegram']) ?>">Telegram — @potapov_sasha</a>
          <a href="<?= e(tel_href($owner['phone'])) ?>"><?= e($owner['phone_pretty']) ?></a>
          <a href="mailto:<?= e($owner['email']) ?>"><?= e($owner['email']) ?></a>
          <span class="mk-contacts-note">MAX · vk.ru/potapov.official</span>
        </div>

        <div class="mk-qrs">
          <?php foreach ($mk['qr'] as $qr): ?>
          <div class="mk-qr-item">
            <span class="mk-qr">
              <img src="/assets/img/qr/<?= e($qr['file']) ?>.webp" alt="<?= e($qr['alt']) ?>" loading="lazy">
            </span>
            <span class="mk-qr-label"><?= e($qr['label']) ?></span>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>

</main>

</body>
</html>
