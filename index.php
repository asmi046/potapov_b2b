<?php
/**
 * Точка входа: маршрутизация, обработка заявки, отдача страниц.
 */

declare(strict_types=1);

require __DIR__ . '/app/helpers.php';
require __DIR__ . '/app/mail.php';

$path = trim(rawurldecode((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH)), '/');

// Заявка с формы.
if ($path === 'api/lead' && strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    handle_lead();
}

// Обычная страница.
$routes = require __DIR__ . '/app/router.php';
$template = $routes[$path] ?? null;

if ($template === null) {
    http_response_code(404);
    header('Content-Type: text/html; charset=utf-8');
    echo render('404');
    exit;
}

header('Content-Type: text/html; charset=utf-8');
require __DIR__ . '/templates/' . $template . '.php';

/**
 * Обработка заявки: проверка, отправка письма, ответ.
 */
function handle_lead(): void
{
    $isAjax = strpos((string) ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? ''), 'XMLHttpRequest') !== false
        || strpos((string) ($_SERVER['HTTP_ACCEPT'] ?? ''), 'application/json') !== false;

    $result = process_lead($_POST);

    if ($isAjax) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(
            ['ok' => $result['ok'], 'message' => $result['message']],
            JSON_UNESCAPED_UNICODE
        );
        exit;
    }

    $query = $result['ok'] ? 'sent=1' : 'error=1';
    header('Location: /?' . $query . '#contact', true, 303);
    exit;
}

/**
 * Валидация, антиспам и отправка.
 *
 * @return array{ok: bool, message: string}
 */
function process_lead(array $post): array
{
    $cfg = config('mail');
    $anti = config('antispam');

    // 1. Honeypot: поле скрыто от людей, заполняют его боты.
    if (trim((string) ($post[$anti['honeypot']] ?? '')) !== '') {
        return ['ok' => true, 'message' => 'Заявка принята'];
    }

    // 2. Время заполнения: человек не мог заполнить форму за пару секунд.
    $startedAt = (int) ($post['t'] ?? 0);
    if ($startedAt > 0 && (time() - $startedAt) < (int) $anti['min_seconds']) {
        return ['ok' => true, 'message' => 'Заявка принята'];
    }

    // 3. Не больше 5 заявок с одного IP в час.
    if (rate_limited()) {
        return ['ok' => false, 'message' => 'Слишком много запросов. Попробуйте позже или напишите в Telegram.'];
    }

    $fields = [
        'Дата' => trim((string) ($post['Дата'] ?? '')),
        'Город' => trim((string) ($post['Город'] ?? '')),
        'Формат' => trim((string) ($post['Формат'] ?? '')),
        'Гостей' => trim((string) ($post['Гостей'] ?? '')),
        'Компания' => trim((string) ($post['Компания'] ?? '')),
        'Контакт' => trim((string) ($post['Контакт'] ?? '')),
        'О мероприятии' => trim((string) ($post['О мероприятии'] ?? '')),
    ];

    $error = validate_lead($fields);
    if ($error !== null) {
        return ['ok' => false, 'message' => $error];
    }

    $lead = [
        'fields' => $fields,
        'ip' => $_SERVER['REMOTE_ADDR'] ?? '—',
        'date' => date('d.m.Y H:i'),
    ];

    log_lead($lead);
    $sent = send_lead_mail(build_lead_mail($lead));

    if (!$sent) {
        return ['ok' => false, 'message' => 'Не удалось отправить письмо. Напишите, пожалуйста, в Telegram: @potapov_sasha'];
    }

    return ['ok' => true, 'message' => 'Заявка отправлена'];
}

/**
 * @return string|null текст ошибки или null, если всё в порядке
 */
function validate_lead(array $f): ?string
{
    if ($f['Дата'] === '') {
        return 'Укажите дату мероприятия';
    }
    $date = DateTime::createFromFormat('Y-m-d', $f['Дата']);
    if (!$date || $date->format('Y-m-d') !== $f['Дата']) {
        return 'Проверьте дату мероприятия';
    }
    if ($date->format('Y-m-d') < date('Y-m-d')) {
        return 'Дата уже прошла — укажите актуальную';
    }
    if ($f['Формат'] === '') {
        return 'Выберите формат мероприятия';
    }
    if ($f['Контакт'] === '') {
        return 'Оставьте телефон или email для связи';
    }

    $contact = $f['Контакт'];
    $hasEmail = (bool) filter_var($contact, FILTER_VALIDATE_EMAIL);
    $digits = preg_replace('/\D/', '', $contact);
    if (!$hasEmail && strlen((string) $digits) < 10) {
        return 'Телефон или email введён некорректно';
    }
    if (mb_strlen($contact) > 120) {
        return 'Слишком длинный контакт';
    }
    if (mb_strlen($f['О мероприятии']) > 2000) {
        return 'Описание мероприятия слишком длинное';
    }
    if ($f['Гостей'] !== '' && !preg_match('/^\d{1,6}$/', $f['Гостей'])) {
        return 'Количество гостей — только цифры';
    }

    return null;
}

/**
 * Ограничение частоты: не больше 5 заявок с одного IP в час.
 */
function rate_limited(): bool
{
    $dir = dirname(__DIR__) . '/storage/logs';
    if (!is_dir($dir)) {
        @mkdir($dir, 0775, true);
    }
    $file = $dir . '/requests.log';
    if (!is_writable($file)) {
        return false;
    }

    $ip = $_SERVER['REMOTE_ADDR'] ?? '—';
    $now = time();

    $lines = @file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
    $recent = [];
    foreach ($lines as $line) {
        [$ts, $lineIp] = array_pad(explode(' ', $line, 2), 2, '');
        if ($lineIp === $ip && $ts !== '' && $now - (int) $ts < 3600) {
            $recent[] = (int) $ts;
        }
    }

    if (count($recent) >= 5) {
        return true;
    }

    @file_put_contents($file, $now . ' ' . $ip . "\n", FILE_APPEND | LOCK_EX);
    return false;
}
