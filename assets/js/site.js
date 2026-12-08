/* Интерактив лендинга: карусель, модалки, мобильное меню, отправка формы. */
(function () {
  'use strict';

  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ------------------------------------------------------- карусель фото */

  var gallery = document.querySelector('.gallery');
  if (gallery) {
    var slides = Array.prototype.slice.call(gallery.querySelectorAll('.gallery-slide'));
    var dots = Array.prototype.slice.call(gallery.querySelectorAll('.gallery-dot'));
    var current = document.querySelector('[data-slide-current]');
    var index = 0;
    var timer = null;

    var show = function (i) {
      index = (i + slides.length) % slides.length;
      slides.forEach(function (slide, k) {
        slide.classList.toggle('on', k === index);
      });
      dots.forEach(function (dot, k) {
        dot.setAttribute('aria-selected', k === index ? 'true' : 'false');
      });
      if (current) {
        current.textContent = String(index + 1).padStart(2, '0');
      }
    };

    var start = function () {
      if (reduceMotion) { return; }
      stop();
      timer = setInterval(function () { show(index + 1); }, 5000);
    };

    var stop = function () {
      if (timer) { clearInterval(timer); timer = null; }
    };

    dots.forEach(function (dot, i) {
      dot.addEventListener('click', function () { show(i); start(); });
    });

    var prev = gallery.querySelector('[data-slide-prev]');
    var next = gallery.querySelector('[data-slide-next]');
    if (prev) { prev.addEventListener('click', function () { show(index - 1); start(); }); }
    if (next) { next.addEventListener('click', function () { show(index + 1); start(); }); }

    gallery.addEventListener('mouseenter', stop);
    gallery.addEventListener('mouseleave', start);
    gallery.addEventListener('focusin', stop);
    gallery.addEventListener('focusout', start);

    // Свайп на телефоне.
    var touchX = null;
    gallery.addEventListener('touchstart', function (e) {
      touchX = e.touches[0].clientX;
      stop();
    }, { passive: true });

    gallery.addEventListener('touchend', function (e) {
      if (touchX === null) { return; }
      var dx = e.changedTouches[0].clientX - touchX;
      if (Math.abs(dx) > 40) { show(index + (dx < 0 ? 1 : -1)); }
      touchX = null;
      start();
    }, { passive: true });

    // Не крутим слайдер во вкладке, которую не видят.
    document.addEventListener('visibilitychange', function () {
      document.hidden ? stop() : start();
    });

    show(0);
    start();
  }

  /* ------------------------------------------------------------ модалки */

  var openModal = function (name) {
    var modal = document.querySelector('[data-modal="' + name + '"]');
    if (!modal) { return; }
    modal.hidden = false;
    document.body.style.overflow = 'hidden';
    var close = modal.querySelector('.modal-close');
    if (close) { close.focus(); }
  };

  var closeModal = function (modal) {
    if (!modal) { return; }
    modal.hidden = true;
    document.body.style.overflow = '';
    // Останавливаем видео в шоуриле.
    var iframe = modal.querySelector('iframe');
    if (iframe) {
      var src = iframe.getAttribute('src');
      iframe.setAttribute('src', src);
    }
  };

  document.querySelectorAll('[data-modal-open]').forEach(function (button) {
    button.addEventListener('click', function () {
      openModal(button.getAttribute('data-modal-open'));
    });
  });

  document.querySelectorAll('[data-modal]').forEach(function (modal) {
    modal.querySelectorAll('[data-modal-close]').forEach(function (el) {
      el.addEventListener('click', function () { closeModal(modal); });
    });
  });

  document.addEventListener('keydown', function (e) {
    if (e.key !== 'Escape') { return; }
    document.querySelectorAll('.modal:not([hidden])').forEach(function (modal) {
      closeModal(modal);
    });
  });

  /* ------------------------------------------------------ мобильное меню */

  var burger = document.querySelector('[data-menu-toggle]');
  var nav = document.getElementById('site-nav');
  if (burger && nav) {
    burger.addEventListener('click', function () {
      var open = nav.classList.toggle('is-open');
      burger.setAttribute('aria-expanded', open ? 'true' : 'false');
      burger.setAttribute('aria-label', open ? 'Закрыть меню' : 'Открыть меню');
    });

    nav.addEventListener('click', function (e) {
      if (e.target.closest('a')) {
        nav.classList.remove('is-open');
        burger.setAttribute('aria-expanded', 'false');
      }
    });
  }

  /* -------------------------------------------------- плавная прокрутка */

  document.querySelectorAll('a[href^="#"]').forEach(function (link) {
    link.addEventListener('click', function (e) {
      var id = link.getAttribute('href');
      if (id === '#' || id.length < 2) { return; }
      var target = document.getElementById(id.slice(1));
      if (!target) { return; }
      e.preventDefault();
      target.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'start' });
      history.replaceState(null, '', id);
    });
  });

  /* ------------------------------------------------------------- форма */

  var form = document.querySelector('.form');
  if (form) {
    var status = form.querySelector('[data-form-status]');
    var submit = form.querySelector('.form-submit');

    form.addEventListener('submit', function (e) {
      if (!window.fetch) { return; }

      e.preventDefault();
      var data = new FormData(form);

      if (submit) {
        submit.disabled = true;
        submit.textContent = 'Отправляем…';
      }
      if (status) {
        status.textContent = '';
        status.classList.remove('is-error');
      }

      fetch(form.getAttribute('action'), {
        method: 'POST',
        body: data,
        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
      })
        .then(function (response) { return response.json(); })
        .then(function (result) {
          if (!result || !result.ok) {
            throw new Error((result && result.message) || 'Не удалось отправить заявку');
          }
          form.parentNode.innerHTML =
            '<div class="form-done">'
            + '<span class="label">ЗАПРОС ОТПРАВЛЕН</span>'
            + '<span class="form-done-title">Спасибо. Проверю дату и свяжусь с вами.</span>'
            + '<a href="/#contact" class="text-link">Отправить ещё один запрос</a>'
            + '</div>';
        })
        .catch(function (error) {
          if (status) {
            status.textContent = error.message || 'Не удалось отправить заявку';
            status.classList.add('is-error');
          }
          if (submit) {
            submit.disabled = false;
            submit.textContent = 'Отправить запрос';
          }
        });
    });
  }
})();
