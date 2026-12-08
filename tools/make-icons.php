<?php
/**
 * Генерация фавикона и apple-touch-icon из фирменного штрихкода.
 * Запуск: php tools/make-icons.php
 */

$widths = [41, 20, 21, 60, 21, 40, 21, 20, 41, 60, 21, 20, 41, 20, 61, 20,
           41, 20, 21, 40, 21, 60, 41, 20, 21, 40, 21, 20, 61, 20, 41, 40];

$root = dirname(__DIR__);
$imgDir = $root . '/assets/img';

// ------------------------------------------------------------- favicon.svg
$total = array_sum($widths);
$barHeight = 100;
$x = 0;
$rects = '';
foreach ($widths as $i => $w) {
    if ($i % 2 === 0) {
        $rects .= sprintf('<rect x="%s" y="0" width="%s" height="%s" fill="#F2F0EC"/>', $x, $w, $barHeight);
    }
    $x += $w;
}

$svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' . $total . ' ' . $barHeight . '">'
    . '<rect width="' . $total . '" height="' . $barHeight . '" fill="#0A0A0A"/>'
    . $rects
    . '</svg>';

file_put_contents($imgDir . '/favicon.svg', $svg);
echo "favicon.svg — " . strlen($svg) . " байт\n";

// ---------------------------------------------------- apple-touch-icon.png
$size = 180;
$pad = 18;
$inner = $size - $pad * 2;

$im = imagecreatetruecolor($size, $size);
$bg = imagecolorallocate($im, 10, 10, 10);
$fg = imagecolorallocate($im, 242, 240, 236);
imagefilledrectangle($im, 0, 0, $size, $size, $bg);

$scale = $inner / $total;
$x = $pad;
foreach ($widths as $i => $w) {
    if ($i % 2 === 0) {
        imagefilledrectangle(
            $im,
            (int) round($x),
            $pad,
            (int) round($x + $w * $scale) - 1,
            $size - $pad - 1,
            $fg
        );
    }
    $x += $w * $scale;
}

imagepng($im, $imgDir . '/apple-touch-icon.png');
echo "apple-touch-icon.png — 180×180\n";
