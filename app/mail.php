<?php
/**
 * Отправка заявок.
 *
 * Транспорт выбирается в app/config.php:
 *   'mail' — штатная mail() через sendmail хостинга;
 *   'smtp' — прямая отправка по SMTP (заполните app/config.php → mail.smtp).
 *
 * В обоих случаях заявка дополнительно пишется в storage/logs/leads.log —
 * это страховка от потери письма, без базы данных.
 */

/**
 * Собирает текст письма по заявке.
 */
function build_lead_mail(array $lead): array
{
    $owner = config('owner');
    $cfg = config('mail');

    $rows = '';
    foreach ($lead['fields'] as $label => $value) {
        $rows .= sprintf("%-22s %s\n", $label . ':', $value);
    }

    $subject = $cfg['subject_prefix'] . ': ' . ($lead['fields']['Формат'] ?? 'заявка')
        . ' — ' . ($lead['fields']['Дата'] ?? '');

    $body = "Новая заявка с сайта {$cfg['from']}\n"
        . str_repeat('-', 48) . "\n"
        . $rows
        . str_repeat('-', 48) . "\n"
        . "IP: {$lead['ip']}\n"
        . "Отправлено: {$lead['date']}\n";

    $headers = [
        'From' => sprintf('%s <%s>', $cfg['from_name'], $cfg['from']),
        'Content-Type' => 'text/plain; charset=UTF-8',
        'X-Mailer' => 'b2b-potapov-event.ru',
    ];

    // В Reply-To ставим почту, только если посетитель указал именно почту.
    $contact = trim((string) $lead['fields']['Контакт']);
    if (filter_var($contact, FILTER_VALIDATE_EMAIL)) {
        $headers['Reply-To'] = $contact;
    }

    return [
        'to' => $cfg['to'],
        'subject' => $subject,
        'body' => $body,
        'headers' => $headers,
    ];
}

/**
 * Отправляет письмо выбранным транспортом.
 */
function send_lead_mail(array $mail): bool
{
    if (config('mail.transport') === 'smtp') {
        return smtp_send(
            $mail['to'],
            $mail['subject'],
            $mail['body'],
            $mail['headers'],
            config('mail.smtp')
        );
    }

    $head = '';
    foreach ($mail['headers'] as $k => $v) {
        $head .= $k . ': ' . $v . "\r\n";
    }

    return @mail(
        $mail['to'],
        mb_encode_mimeheader($mail['subject'], 'UTF-8'),
        str_replace("\n", "\r\n", $mail['body']),
        $head
    );
}

/**
 * Минимальный SMTP-клиент: EHLO -> STARTTLS -> AUTH LOGIN -> DATA.
 */
function smtp_send(string $to, string $subject, string $body, array $headers, array $cfg): bool
{
    $host = (string) $cfg['host'];
    $port = (int) $cfg['port'];
    if ($host === '') {
        return false;
    }

    $socket = @fsockopen($host, $port, $errno, $errstr, 15);
    if (!$socket) {
        return false;
    }
    stream_set_timeout($socket, 15);

    $read = function () use ($socket): string {
        $data = '';
        while (($line = fgets($socket, 1024)) !== false) {
            $data .= $line;
            if (strlen($line) < 4 || $line[3] === ' ') {
                break;
            }
        }
        return $data;
    };
    $write = function (string $cmd) use ($socket): string {
        fwrite($socket, $cmd . "\r\n");
        return $read();
    };

    $read(); // приветствие
    $write('EHLO ' . ($cfg['helo'] ?? 'localhost'));

    if (($cfg['secure'] ?? '') === 'tls') {
        $write('STARTTLS');
        if (!stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
            fclose($socket);
            return false;
        }
        $write('EHLO ' . ($cfg['helo'] ?? 'localhost'));
    }

    if (($cfg['user'] ?? '') !== '') {
        $write('AUTH LOGIN');
        $write(base64_encode($cfg['user']));
        $write(base64_encode($cfg['pass']));
    }

    $from = config('mail.from');
    $write('MAIL FROM:<' . $from . '>');
    $write('RCPT TO:<' . $to . '>');
    $write('DATA');

    $head = '';
    foreach ($headers as $k => $v) {
        $head .= $k . ': ' . $v . "\r\n";
    }
    $message = $head . "\r\n" . str_replace("\n", "\r\n", $body);
    $message = preg_replace('/^\./m', '..', $message);

    fwrite($socket, $message . "\r\n.\r\n");
    $result = $read();
    $write('QUIT');
    fclose($socket);

    return strpos($result, '250') !== false;
}

/**
 * Сохраняет заявку в лог-файл (страховка).
 */
function log_lead(array $lead): void
{
    $dir = dirname(__DIR__) . '/storage/logs';
    if (!is_dir($dir)) {
        @mkdir($dir, 0775, true);
    }
    if (!is_writable($dir)) {
        return;
    }

    $line = sprintf(
        "[%s] ip=%s формат=%s контакт=%s\n",
        date('Y-m-d H:i:s'),
        $lead['ip'],
        $lead['fields']['Формат'] ?? '-',
        $lead['fields']['Контакт'] ?? '-'
    );
    @file_put_contents($dir . '/leads.log', $line, FILE_APPEND | LOCK_EX);
}
