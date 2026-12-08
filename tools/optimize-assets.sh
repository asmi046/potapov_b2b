#!/usr/bin/env bash
# Конвертация ассетов из claud_src/assets в assets/img (WebP + srcset).
# Требуется cwebp (brew install webp). Запуск: ./tools/optimize-assets.sh
set -euo pipefail

SRC="$(cd "$(dirname "$0")/.." && pwd)/claud_src/assets"
DST="$(cd "$(dirname "$0")/.." && pwd)/assets/img"

mkdir -p "$DST/clients" "$DST/qr"

# photo <исходник> <имя> — три размера: 1600 / 960 / 640
photo() {
  local src="$SRC/$1" out="$DST/$2"
  [ -f "$src" ] || { echo "нет файла: $src"; return 1; }
  cwebp -quiet -q 95 -sharp_yuv -m 6 -resize 1600 0 "$src" -o "${out}-1600.webp"
  cwebp -quiet -q 95 -sharp_yuv -m 6 -resize 960 0  "$src" -o "${out}-960.webp"
  cwebp -quiet -q 95 -sharp_yuv -m 6 -resize 640 0  "$src" -o "${out}-640.webp"
  echo "  $2"
}

# logo <исходник> <имя> — один размер, прозрачность сохраняется
logo() {
  local src="$SRC/$1" out="$DST/$2"
  [ -f "$src" ] || { echo "нет файла: $src"; return 1; }
  cwebp -quiet -q 95 -alpha_q 100 -m 6 "$src" -o "${out}.webp"
  echo "  $2"
}

echo "Фото:"
# Герой берём из исходника без конвертации — файл копируется как есть.
cp "$SRC/potapov-spot-gesture.jpg" "$DST/hero-gesture.jpg"
cp "$SRC/potapov-spot-pockets.jpg" "$DST/hero-pockets.jpg"
echo "  hero-gesture.jpg (исходник)"
echo "  hero-pockets.jpg (исходник)"

photo potapov-glasses.jpg    tv-glasses
photo potapov-squat.jpg      tv-squat
photo potapov-lens.jpg       mk-lens
photo stage-audience.jpg     stage-audience
photo stage-interview.jpg    stage-interview
photo stage-hall.jpg         stage-hall
photo stage-guest-mic.jpg    stage-guest-mic
photo stage-drums.jpg        stage-drums
photo stage-sponsors.jpg     stage-sponsors
photo audience-rows.jpg      audience-rows
photo audience-mic.jpg       mk-audience-mic
photo c-napkins.jpg          mk-napkins
photo c-stage-point.jpg      mk-stage-point

echo "Скриншоты факт-чека:"
photo business46-factcheck.png  factcheck-business46
photo evtalent-factcheck.png    factcheck-evtalent

echo "Логотипы и иконки:"
logo channel1-logo.webp   channel1
logo russia1-logo.png     russia1
logo icon-max.png         icon-max
logo icon-vk.png          icon-vk
cp "$SRC/vesti-frame.webp" "$DST/vesti-frame.webp"
echo "  vesti-frame (копия)"

echo "Логотипы клиентов:"
for f in "$SRC"/clients/*.png; do
  n="$(basename "$f" .png)"
  cwebp -quiet -q 95 -alpha_q 100 -m 6 "$f" -o "$DST/clients/${n}.webp"
  echo "  clients/$n"
done

echo "QR-коды (генерируются локально, без внешнего API):"
qr() {
  local name="$1" url="$2"
  curl -fsSL --max-time 25 \
    "https://api.qrserver.com/v1/create-qr-code/?size=300x300&margin=0&data=$(python3 -c 'import urllib.parse,sys;print(urllib.parse.quote(sys.argv[1],safe=""))' "$url")" \
    -o "$DST/qr/${name}.png"
  cwebp -quiet -q 92 "$DST/qr/${name}.png" -o "$DST/qr/${name}.webp"
  rm -f "$DST/qr/${name}.png"
  echo "  qr/$name"
}
qr award-dzen    "https://dzen.ru/b/ZRvCUCH-zAEt-6ur"
qr award-mir-prava "https://sarnovosti.ru/news/opredeleny-pobediteli-xv-vserossiyskogo-konkursa-televizionnykh-filmov-i-programm-mir-prava/"
qr business46    "https://business46.ru"
qr evtalent      "https://evtalent.ru/"
qr showreel      "https://kinescope.io/nSQvt1pT1mr6niDfq7Eskt"
qr photos-hd     "https://disk.yandex.ru/d/pkxGXnqULtcoAw"
qr telegram      "https://t.me/potapov_sasha"

echo "Готово. Размер assets/img:"
du -sh "$DST"
