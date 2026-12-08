<?php
/**
 * Настройки сайта. Всё, что может поменяться со временем, живёт здесь.
 */

return [
    'site' => [
        'title' => 'Александр Потапов — ведущий деловых мероприятий',
        'description' => 'Телеведущий и модератор деловых событий: форумы, конференции, панельные '
            . 'дискуссии, гала-вечера, корпоративы. 15 лет на сцене и в эфире, работа по всей России.',
        'url' => 'https://b2b-potapov-event.ru',
        'locale' => 'ru_RU',
        'og_image' => 'assets/img/hero-gesture-1600.webp',
        'theme_color' => '#0A0A0A',
    ],

    'owner' => [
        'name' => 'Александр Потапов',
        'role' => 'Телеведущий · модератор деловых событий',
        'phone' => '+79207053348',
        'phone_pretty' => '+7 920 705-33-48',
        'email' => 'potapovvv661@gmail.com',
        'telegram' => 'https://t.me/potapov_sasha',
        'telegram_label' => 'Telegram — @potapov_sasha',
        'vk' => 'https://vk.ru/potapov.official',
        'max' => 'https://max.ru/u/f9LHodD0cOKSIU986bG4adwEVlteuQikFjY96WOufmTaxlHDlg1qY9i2MU8',
        'city' => 'Курск',
        'area' => 'Вся Россия',
    ],

    // Заявки с формы. Письма приходят на mail.to.
    'mail' => [
        'to' => 'potapovvv661@gmail.com',
        'from' => 'noreply@b2b-potapov-event.ru',
        'from_name' => 'b2b-potapov-event.ru',
        'subject_prefix' => 'Заявка с сайта',
        // 'mail' — штатная функция mail() через sendmail хостинга.
        // 'smtp' — отправка через SMTP-сервер (заполнить host/port/user/pass).
        'transport' => 'mail',
        'smtp' => [
            'host' => '',
            'port' => 587,
            'user' => '',
            'pass' => '',
            'secure' => 'tls',
        ],
    ],

    // Антиспам: скрытое поле и минимальное время заполнения формы (секунды).
    'antispam' => [
        'honeypot' => 'website',
        'min_seconds' => 3,
    ],

    // Куда ведёт форма (обрабатывается в index.php).
    'form_endpoint' => '/api/lead',
];
