<?php
/**
 * @var array $contact
 * @var bool  $sent   — заявка отправлена (после редиректа ?sent=1)
 * @var bool  $error  — заявка не отправлена (?error=1)
 */
$owner = config('owner');
$anti = config('antispam');
?>
<section class="section contact" id="contact">
  <div class="contact-glow" aria-hidden="true"></div>

  <div class="contact-inner">
    <div class="contact-text">
      <span class="label label--wrap"><?= e($contact['steps']) ?></span>
      <h2 class="h2 h2-contact"><?= e($contact['title']) ?></h2>
      <p class="lead"><?= e($contact['lead']) ?></p>

      <div class="contacts">
        <a href="<?= e($owner['telegram']) ?>" target="_blank" rel="noopener"><?= e($owner['telegram_label']) ?></a>
        <a href="<?= e(tel_href($owner['phone'])) ?>"><?= e($owner['phone_pretty']) ?></a>
        <a href="mailto:<?= e($owner['email']) ?>"><?= e($owner['email']) ?></a>

        <div class="socials">
          <a href="<?= e($owner['max']) ?>" target="_blank" rel="noopener" aria-label="MAX" title="MAX">
            <img src="/assets/img/icon-max.webp" alt="MAX" width="192" height="192" loading="lazy" decoding="async">
          </a>
          <a href="<?= e($owner['vk']) ?>" target="_blank" rel="noopener" aria-label="ВКонтакте" title="ВКонтакте">
            <img src="/assets/img/icon-vk.webp" alt="ВКонтакте" width="192" height="192" loading="lazy" decoding="async">
          </a>
        </div>
      </div>
    </div>

    <div class="contact-form-wrap">
      <?php if ($sent): ?>
      <div class="form-done">
        <span class="label">ЗАПРОС ОТПРАВЛЕН</span>
        <span class="form-done-title">Спасибо. Проверю дату и свяжусь с вами.</span>
        <a href="/#contact" class="text-link">Отправить ещё один запрос</a>
      </div>

      <?php else: ?>
      <?php if ($error): ?>
      <div class="form-error" role="alert">
        Не удалось отправить заявку. Напишите, пожалуйста, в Telegram: @potapov_sasha
      </div>
      <?php endif; ?>

      <form class="form" method="post" action="<?= e(config('form_endpoint')) ?>" novalidate>
        <input type="hidden" name="t" value="<?= time() ?>">
        <div class="honeypot" aria-hidden="true">
          <label>Не заполняйте это поле<input type="text" name="<?= e($anti['honeypot']) ?>" tabindex="-1" autocomplete="off"></label>
        </div>

        <label class="field">
          <span class="field-label">Дата мероприятия</span>
          <input type="date" name="Дата" required min="<?= date('Y-m-d') ?>">
        </label>

        <label class="field">
          <span class="field-label">Город</span>
          <input type="text" name="Город" placeholder="Москва" autocomplete="address-level2">
        </label>

        <fieldset class="field field-full">
          <legend class="field-label">Формат</legend>
          <div class="chips">
            <?php foreach ($contact['chips'] as $i => $chip): ?>
            <label class="chip">
              <input type="radio" name="Формат" value="<?= e($chip) ?>"<?= $i === 0 ? ' checked' : '' ?>>
              <span><?= e($chip) ?></span>
            </label>
            <?php endforeach; ?>
          </div>
        </fieldset>

        <label class="field">
          <span class="field-label">Количество гостей</span>
          <input type="text" name="Гостей" placeholder="Примерно" inputmode="numeric">
        </label>

        <label class="field">
          <span class="field-label">Компания</span>
          <input type="text" name="Компания" placeholder="Организатор" autocomplete="organization">
        </label>

        <label class="field field-full">
          <span class="field-label">Телефон или email</span>
          <input type="text" name="Контакт" required placeholder="Как с вами связаться" autocomplete="tel">
        </label>

        <label class="field field-full">
          <span class="field-label">О мероприятии</span>
          <textarea name="О мероприятии" rows="3" placeholder="Тема, программа, спикеры"></textarea>
        </label>

        <div class="field-full">
          <button type="submit" class="btn btn-primary form-submit">Отправить запрос</button>
          <p class="form-note" data-form-status role="status"></p>
        </div>
      </form>
      <?php endif; ?>
    </div>
  </div>
</section>
