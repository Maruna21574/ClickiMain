<?php
/** Žiadosť o spätné volanie (templates/callback.php). */
require_once __DIR__ . '/inc/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/kontakt#spat');
}

$phone = trim((string)($_POST['phone'] ?? ''));
$topics = contact_topics();
$topic = (string)($_POST['tema'] ?? '');
$label = $topics[$topic]['label'] ?? '';
$digits = strlen(preg_replace('/\D/', '', $phone));

if (!csrf_verify() || !preg_match('/^\+?[0-9 ()\/.-]{9,20}$/', $phone) || $digits < 9) {
    redirect('/kontakt?volanie=chyba#spat');
}
$spam = spam_check('volanie');
if ($spam === 'silent') {
    redirect('/kontakt?odoslane=1&volanie=1'); // roboty: tvárime sa, že prešlo
}
if ($spam === 'limit') {
    redirect('/kontakt?volanie=limit#spat');
}

$message = 'Žiadosť o spätné volanie' . ($label !== '' ? "\nZáujem o: $label" : '');
db()->prepare('INSERT INTO messages (name, email, phone, budget, website, message) VALUES (?, ?, ?, ?, ?, ?)')
    ->execute(['Spätné volanie', '', $phone, '', '', $message]);
spam_done('volanie');
redirect_then('/kontakt?odoslane=1&volanie=1', function () use ($phone, $label) {
    mail_admin('Zavolať späť: ' . $phone, ['Telefón' => $phone, 'Záujem o' => $label], '', '', $phone);
});
