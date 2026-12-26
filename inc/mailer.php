<?php
/**
 * Odosielanie e-mailov cez SMTP schránky (bez knižníc). Prístup je v inc/mail-config.php.
 * send_mail() vráti false pri chybe a dôvod zapíše do data/mail.log — formulár sa kvôli tomu nezastaví,
 * dopyt je vždy uložený aj v databáze (admin → Správy).
 */

function send_mail(string $to, string $subject, string $html, string $text, ?string $replyTo = null, array $images = []): bool
{
    $file = __DIR__ . '/mail-config.php';
    $cfg = is_file($file) ? require $file : null;
    $clean = static fn(string $s): string => trim(str_replace(["\r", "\n", "\0"], ' ', $s));
    $to = $clean($to);
    if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
        return false;
    }
    if (!$cfg || $cfg['pass'] === '') {
        mail_log("chýba inc/mail-config.php, neodoslané pre $to");
        return false;
    }
    $from = $cfg['user'];
    $word = static fn(string $s): string => mb_encode_mimeheader($clean($s), 'UTF-8', 'B', "\r\n");
    $mixed = 'r' . bin2hex(random_bytes(12));
    $alt = 'a' . bin2hex(random_bytes(12));

    $head = [
        'Date: ' . date('r'),
        'Message-ID: <' . bin2hex(random_bytes(16)) . '@' . substr(strrchr($from, '@'), 1) . '>',
        'From: Clicki <' . $from . '>',
        'To: <' . $to . '>',
        'Subject: ' . $word($subject),
        'MIME-Version: 1.0',
        'Content-Type: multipart/related; boundary="' . $mixed . '"',
    ];
    if ($replyTo !== null && filter_var($clean($replyTo), FILTER_VALIDATE_EMAIL)) {
        $head[] = 'Reply-To: <' . $clean($replyTo) . '>';
    }
    $part = static fn(string $type, string $body): string => "Content-Type: $type; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n" . chunk_split(base64_encode($body));
    $msg = implode("\r\n", $head) . "\r\n\r\n"
        . "--$mixed\r\nContent-Type: multipart/alternative; boundary=\"$alt\"\r\n\r\n"
        . "--$alt\r\n" . $part('text/plain', $text)
        . "--$alt\r\n" . $part('text/html', $html)
        . "--$alt--\r\n";
    foreach ($images as $cid => $path) {
        if (!is_file($path)) continue;
        $mime = str_ends_with($path, '.gif') ? 'image/gif' : 'image/png';
        $msg .= "--$mixed\r\nContent-Type: $mime; name=\"" . basename($path) . "\"\r\nContent-Transfer-Encoding: base64\r\n"
            . "Content-ID: <$cid>\r\nContent-Disposition: inline; filename=\"" . basename($path) . "\"\r\n\r\n" . chunk_split(base64_encode(file_get_contents($path)));
    }
    $msg .= "--$mixed--\r\n";

    $error = smtp_deliver($cfg, $to, $msg);
    if ($error !== null) {
        mail_log("$to: $error");
        return false;
    }
    return true;
}

/** Vráti null pri úspechu, inak popis chyby (bez prihlasovacích údajov). */
function smtp_deliver(array $cfg, string $to, string $msg): ?string
{
    $socket = @stream_socket_client('ssl://' . $cfg['host'] . ':' . $cfg['port'], $errno, $errstr, 8);
    if (!$socket) {
        return "spojenie zlyhalo ($errno $errstr)";
    }
    stream_set_timeout($socket, 12);
    $say = static function (?string $line, string $expect, string $step) use ($socket): void {
        if ($line !== null) fwrite($socket, $line . "\r\n");
        do {
            $reply = fgets($socket, 600);
        } while ($reply !== false && isset($reply[3]) && $reply[3] === '-');
        if ($reply === false || !str_starts_with($reply, $expect)) {
            throw new RuntimeException("$step: " . trim((string)$reply));
        }
    };
    try {
        $say(null, '220', 'pozdrav');
        $say('EHLO clicki.sk', '250', 'EHLO');
        $say('AUTH LOGIN', '334', 'AUTH');
        $say(base64_encode($cfg['user']), '334', 'meno');
        $say(base64_encode($cfg['pass']), '235', 'prihlásenie');
        $say('MAIL FROM:<' . $cfg['user'] . '>', '250', 'MAIL FROM');
        $say("RCPT TO:<$to>", '25', 'RCPT TO');
        $say('DATA', '354', 'DATA');
        $say(preg_replace('/^\./m', '..', $msg) . '.', '250', 'obsah');
        fwrite($socket, "QUIT\r\n");
        return null;
    } catch (RuntimeException $e) {
        return $e->getMessage();
    } finally {
        fclose($socket);
    }
}

function mail_log(string $line): void
{
    @file_put_contents(DATA_DIR . '/mail.log', date('c') . ' ' . $line . "\n", FILE_APPEND | LOCK_EX);
}
