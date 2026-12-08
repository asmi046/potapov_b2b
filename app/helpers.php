<?php
/**
 * Помощники шаблонов и ядра.
 */

// Экранирование вывода.
function e(?string $s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// Доступ к настройкам: config('site.url'), config('mail.to').
function config(string $key, $default = null)
{
    static $config;
    $config ??= require __DIR__ . '/config.php';

    $value = $config;
    foreach (explode('.', $key) as $part) {
        if (!is_array($value) || !array_key_exists($part, $value)) {
            return $default;
        }
        $value = $value[$part];
    }
    return $value;
}

// Рендер шаблона из templates/ с переменными.
function render(string $template, array $vars = []): string
{
    $file = __DIR__ . '/../templates/' . $template . '.php';
    if (!is_file($file)) {
        throw new RuntimeException("Шаблон не найден: $template");
    }
    extract($vars, EXTR_SKIP);
    ob_start();
    require $file;
    return (string) ob_get_clean();
}

/**
 * Фирменный знак — штрихкод из вертикальных полос.
 * Пропорции полос взяты из прототипа (ширина 104px при высоте 24px),
 * поэтому знак масштабируется под любую высоту: от 24px в шапке до 7mm
 * на обложке медиакита.
 */
function brand_mark(string $height = '24px', string $class = ''): string
{
    $widths = [4, 2, 2, 6, 2, 4, 2, 2, 4, 6, 2, 2, 4, 2, 6, 2,
               4, 2, 2, 4, 2, 6, 4, 2, 2, 4, 2, 2, 6, 2, 4, 2];

    $total = array_sum($widths);
    $bars = '';
    foreach ($widths as $i => $w) {
        $pct = round($w / $total * 10000) / 100;
        $bars .= '<span style="flex:0 0 ' . $pct . '%;background:'
            . ($i % 2 ? 'transparent' : '#F2F0EC') . '"></span>';
    }

    return '<span class="brand-mark ' . e($class) . '" style="height:' . e($height) . '">'
        . $bars . '</span>';
}

/**
 * Картинка с srcset: отдаёт подходящий размер в зависимости от экрана.
 * $name — базовое имя без расширения (например hero-gesture).
 */
function picture(string $name, string $alt, string $sizes = '100vw', string $class = '', string $style = ''): string
{
    $attr = $style !== '' ? ' style="' . e($style) . '"' : '';
    $cls = $class !== '' ? ' class="' . e($class) . '"' : '';

    return '<img' . $cls . $attr . ' src="/assets/img/' . e($name) . '-960.webp"'
        . ' srcset="/assets/img/' . e($name) . '-640.webp 640w,'
        . ' /assets/img/' . e($name) . '-960.webp 960w,'
        . ' /assets/img/' . e($name) . '-1600.webp 1600w"'
        . ' sizes="' . e($sizes) . '" alt="' . e($alt) . '" loading="lazy" decoding="async">';
}

// Первое изображение в списке не должно лениться грузиться.
function picture_eager(string $name, string $alt, string $sizes = '100vw', string $class = '', string $style = ''): string
{
    return str_replace('loading="lazy"', 'loading="eager" fetchpriority="high"',
        picture($name, $alt, $sizes, $class, $style));
}

// Форматирование телефона для tel:
function tel_href(string $phone): string
{
    return 'tel:' . preg_replace('/[^0-9+]/', '', $phone);
}
