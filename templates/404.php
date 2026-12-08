<?php
/** Страница 404. */
$owner = config('owner');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Страница не найдена — <?= e($owner['name']) ?></title>
<meta name="robots" content="noindex">
<link rel="icon" href="/assets/img/favicon.svg" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Golos+Text:wght@400;500;600;700&family=JetBrains+Mono:wght@500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/assets/css/site.css">
</head>
<body>
<div class="section" style="min-height:60vh;display:flex;flex-direction:column;justify-content:center;gap:24px">
  <span class="label">ОШИБКА 404</span>
  <h1 class="h2">Такой страницы нет</h1>
  <p class="lead">Возможно, ссылка устарела. Посмотрите лендинг или напишите напрямую.</p>
  <div style="display:flex;gap:14px;align-items:center;flex-wrap:wrap">
    <a href="/" class="btn btn-primary">На главную</a>
    <a href="mailto:<?= e($owner['email']) ?>" class="btn btn-ghost"><?= e($owner['email']) ?></a>
  </div>
</div>
</body>
</html>
