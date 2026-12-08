<?php
/**
 * Главная страница: собирает секции лендинга.
 */
$c = require __DIR__ . '/../app/content.php';

$sent = isset($_GET['sent']);
$error = isset($_GET['error']);

$body = render('sections/nav', ['nav' => $c['nav']])
    . render('sections/hero', ['hero' => $c['hero']])
    . render('sections/approach', ['approach' => $c['approach']])
    . render('sections/formats', ['formats' => $c['formats']])
    . render('sections/gallery', ['gallery' => $c['gallery']])
    . render('sections/project', ['project' => $c['project']])
    . render('sections/tv', ['tv' => $c['tv']])
    . render('sections/clients', ['clients' => $c['clients']])
    . render('sections/quality', ['quality' => $c['quality']])
    . render('sections/kit', ['kit' => $c['kit']])
    . render('sections/contact', ['contact' => $c['contact'], 'sent' => $sent, 'error' => $error])
    . render('sections/footer', ['footer' => $c['footer'], 'owner' => config('owner')])
    . render('sections/modals', ['tv' => $c['tv']]);

echo render('layout', [
    'content' => '<div class="page" id="top">' . $body . '</div>',
    'title' => config('site.title'),
    'description' => config('site.description'),
    'canonical' => config('site.url') . '/',
    'scripts' => ['/assets/js/site.js'],
]);
