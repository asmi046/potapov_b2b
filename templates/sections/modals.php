<?php
/** @var array $tv */
$frame = $tv['frame'];
?>
<div class="modal" id="modal-frame" data-modal="frame" hidden>
  <div class="modal-backdrop" data-modal-close></div>
  <div class="modal-box" role="dialog" aria-modal="true" aria-label="Кадр из эфира">
    <div class="modal-head">
      <span class="label label-light">ВЕСТИ · РОССИЯ-1</span>
      <button type="button" class="modal-close" data-modal-close>Закрыть ✕</button>
    </div>
    <div class="modal-frame">
      <iframe src="https://kinescope.io/embed/2JuT4Q7w6nqCTudUJJffVU?autoplay=1"
              title="<?= e($frame['alt']) ?>"
              allow="autoplay; fullscreen; picture-in-picture; encrypted-media; gyroscope; accelerometer; clipboard-write; screen-wake-lock"
              allowfullscreen="true" loading="lazy"></iframe>
    </div>
  </div>
</div>

<div class="modal" id="modal-reel" data-modal="reel" hidden>
  <div class="modal-backdrop" data-modal-close></div>
  <div class="modal-box modal-box-wide" role="dialog" aria-modal="true" aria-label="Промо Александра Потапова">
    <div class="modal-head">
      <span class="label label-light"><span class="live-dot" aria-hidden="true"></span> ПРОМО · АЛЕКСАНДР ПОТАПОВ</span>
      <button type="button" class="modal-close" data-modal-close>Закрыть ✕</button>
    </div>
    <div class="modal-frame">
      <iframe src="https://kinescope.io/embed/nSQvt1pT1mr6niDfq7Eskt?autoplay=1"
              title="Промо Александра Потапова"
              allow="autoplay; fullscreen; picture-in-picture; encrypted-media; gyroscope; accelerometer; clipboard-write; screen-wake-lock"
              allowfullscreen="true" loading="lazy"></iframe>
    </div>
  </div>
</div>
