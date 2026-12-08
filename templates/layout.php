<?php
/**
 * Общий каркас страницы: SEO-метаданные, Open Graph, Schema.org.
 *
 * @var string $content      — готовое содержимое страницы
 * @var string $title        — заголовок для <title>
 * @var string $description  — описание
 * @var string $bodyClass    — класс для <body>
 * @var string $canonical    — канонический URL
 * @var string $extraHead    — дополнительный код в <head>
 * @var array  $scripts      — JS-файлы в конце страницы
 */
$site = config('site');
$owner = config('owner');

$title = $title ?? $site['title'];
$description = $description ?? $site['description'];
$bodyClass = $bodyClass ?? '';
$canonical = $canonical ?? ($site['url'] . '/');
$ogImage = $site['url'] . '/' . $site['og_image'];
$extraHead = $extraHead ?? '';
$scripts = $scripts ?? [];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($description) ?>">
<link rel="canonical" href="<?= e($canonical) ?>">
<meta name="theme-color" content="<?= e($site['theme_color']) ?>">

<meta property="og:type" content="website">
<meta property="og:locale" content="<?= e($site['locale']) ?>">
<meta property="og:site_name" content="<?= e($owner['name']) ?>">
<meta property="og:title" content="<?= e($title) ?>">
<meta property="og:description" content="<?= e($description) ?>">
<meta property="og:url" content="<?= e($canonical) ?>">
<meta property="og:image" content="<?= e($ogImage) ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e($title) ?>">
<meta name="twitter:description" content="<?= e($description) ?>">
<meta name="twitter:image" content="<?= e($ogImage) ?>">

<link rel="icon" href="/assets/img/favicon.svg" type="image/svg+xml">
<link rel="apple-touch-icon" href="/assets/img/apple-touch-icon.png">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Golos+Text:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/assets/css/site.css">

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "Person",
      "@id": "<?= e($site['url']) ?>/#person",
      "name": "<?= e($owner['name']) ?>",
      "jobTitle": "Телеведущий, модератор деловых мероприятий",
      "description": "<?= e($description) ?>",
      "url": "<?= e($site['url']) ?>/",
      "image": "<?= e($ogImage) ?>",
      "telephone": "<?= e($owner['phone']) ?>",
      "email": "<?= e($owner['email']) ?>",
      "address": {
        "@type": "PostalAddress",
        "addressLocality": "<?= e($owner['city']) ?>",
        "addressCountry": "RU"
      },
      "knowsAbout": ["Модерация мероприятий", "Телеведущий", "Форумы и конференции", "Панельные дискуссии"],
      "sameAs": [
        "<?= e($owner['telegram']) ?>",
        "<?= e($owner['vk']) ?>",
        "<?= e($owner['max']) ?>"
      ]
    },
    {
      "@type": "Service",
      "name": "Ведение деловых мероприятий",
      "serviceType": "Телеведущий и модератор деловых событий",
      "provider": { "@id": "<?= e($site['url']) ?>/#person" },
      "areaServed": "Россия",
      "url": "<?= e($site['url']) ?>/",
      "description": "Форумы, конференции, панельные дискуссии, камерные деловые встречи, гала-вечера, онлайн и гибридные форматы."
    }
  ]
}
</script>
<?= $extraHead ?>
</head>
<body class="<?= e($bodyClass) ?>">

<?= $content ?>

<?php foreach ($scripts as $src): ?>
<script src="<?= e($src) ?>" defer></script>
<?php endforeach; ?>
</body>
</html>
