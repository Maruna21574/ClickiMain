<?php
/**
 * E-mailové šablóny: potvrdenie pre klienta (v jazyku, v ktorom formulár odoslal) a upozornenie pre nás.
 * Tabuľkový layout a štýly priamo v značkách, aby sedeli v Gmaile, Outlooku aj v mobile.
 */

const MAIL_TEXT = [
    'sk' => [
        'contact' => ['subject' => 'Váš dopyt máme — Clicki', 'title' => 'Ďakujeme, dopyt máme', 'intro' => 'Vaša správa k nám dorazila. Pozrieme sa na ňu a ozveme sa vám do 6 hodín s konkrétnymi krokmi.'],
        'quote' => ['subject' => 'Vaša konfigurácia webu — Clicki', 'title' => 'Ďakujeme, pripravujeme ponuku', 'intro' => 'Toto ste si naklikali. Cenovú ponuku na mieru vám pošleme do 6 hodín.'],
        'booking' => ['subject' => 'Rezervácia hovoru %s o %s — Clicki', 'title' => 'Termín je váš', 'intro' => 'Zavoláme vám na číslo %s. Ak potrebujete termín zmeniť, stačí odpovedať na tento e-mail alebo zavolať.'],
        'hello' => 'Dobrý deň', 'topics' => 'Máte záujem o', 'budget' => 'Orientačný rozpočet', 'selection' => 'Váš výber', 'when' => 'Termín hovoru',
        'next' => 'Čo bude nasledovať', 'steps' => [['Prejdeme váš dopyt', 'Pozrieme sa, čo potrebujete a či už máte web.'], ['Ozveme sa', 'Do 6 hodín s otázkami alebo rovno s návrhom.'], ['Dostanete ponuku', 'Jasný rozsah, cena a termín. Nezáväzne a zadarmo.']],
        'call' => 'Zavolať', 'work' => 'Naše práce', 'sign' => 'Tešíme sa na spoluprácu,', 'team' => 'tím Clicki',
        'why' => 'Tento e-mail ste dostali, lebo bol na clicki.sk vyplnený formulár s vašou adresou. Ak ste to neboli vy, môžete ho ignorovať.',
        'slogan' => 'Weby · e-shopy · SEO · sociálne siete · grafika · fotografia',
    ],
    'cs' => [
        'contact' => ['subject' => 'Vaši poptávku máme — Clicki', 'title' => 'Děkujeme, poptávku máme', 'intro' => 'Vaše zpráva k nám dorazila. Podíváme se na ni a do 6 hodin se ozveme s konkrétními kroky.'],
        'quote' => ['subject' => 'Vaše konfigurace webu — Clicki', 'title' => 'Děkujeme, připravujeme nabídku', 'intro' => 'Tohle jste si naklikali. Cenovou nabídku na míru vám pošleme do 6 hodin.'],
        'booking' => ['subject' => 'Rezervace hovoru %s v %s — Clicki', 'title' => 'Termín je váš', 'intro' => 'Zavoláme vám na číslo %s. Pokud potřebujete termín změnit, stačí odpovědět na tento e-mail nebo zavolat.'],
        'hello' => 'Dobrý den', 'topics' => 'Máte zájem o', 'budget' => 'Orientační rozpočet', 'selection' => 'Váš výběr', 'when' => 'Termín hovoru',
        'next' => 'Co bude následovat', 'steps' => [['Projdeme vaši poptávku', 'Podíváme se, co potřebujete a jestli už web máte.'], ['Ozveme se', 'Do 6 hodin s dotazy nebo rovnou s návrhem.'], ['Dostanete nabídku', 'Jasný rozsah, cena a termín. Nezávazně a zdarma.']],
        'call' => 'Zavolat', 'work' => 'Naše práce', 'sign' => 'Těšíme se na spolupráci,', 'team' => 'tým Clicki',
        'why' => 'Tento e-mail jste dostali, protože na clicki.sk někdo vyplnil formulář s vaší adresou. Pokud jste to nebyli vy, můžete ho ignorovat.',
        'slogan' => 'Weby · e-shopy · SEO · sociální sítě · grafika · fotografie',
    ],
    'en' => [
        'contact' => ['subject' => 'We received your enquiry — Clicki', 'title' => 'Thank you, we got it', 'intro' => 'Your message has arrived. We will look at it and get back to you within 6 hours with concrete next steps.'],
        'quote' => ['subject' => 'Your website configuration — Clicki', 'title' => 'Thank you, your quote is on the way', 'intro' => 'Here is what you selected. We will send you a tailored quote within 6 hours.'],
        'booking' => ['subject' => 'Call booked for %s at %s — Clicki', 'title' => 'Your time is booked', 'intro' => 'We will call you on %s. If you need to change the time, just reply to this e-mail or give us a ring.'],
        'hello' => 'Hello', 'topics' => 'You are interested in', 'budget' => 'Approximate budget', 'selection' => 'Your selection', 'when' => 'Call time',
        'next' => 'What happens next', 'steps' => [['We review your enquiry', 'We look at what you need and your current website.'], ['We get in touch', 'Within 6 hours, with questions or a first proposal.'], ['You get a quote', 'Clear scope, price and timeline. Free, no obligation.']],
        'call' => 'Call us', 'work' => 'Our work', 'sign' => 'Looking forward to working with you,', 'team' => 'the Clicki team',
        'why' => 'You received this because a form on clicki.sk was filled in with your address. If it was not you, you can ignore it.',
        'slogan' => 'Websites · e-shops · SEO · social media · design · photography',
    ],
];

/** Adresa ostrého webu pre odkazy v e-mailoch (z lokálneho vývoja by inak viedli na clicki.test). */
function mail_site(string $path, string $lang): string
{
    return 'https://clicki.sk' . lang_path($path, $lang);
}

function mail_images(): array
{
    return ['logo' => SITE_ROOT . '/assets/img/mail/logo.png', 'banner' => SITE_ROOT . '/assets/img/mail/banner.gif'];
}

/** Spoločný obal: logo, animovaný banner, obsah, pätička. $body je hotové HTML (riadky tabuľky). */
function mail_layout(string $lang, string $title, string $preheader, string $body, string $footnote): string
{
    $font = "font-family:'Space Grotesk',Inter,Segoe UI,Helvetica,Arial,sans-serif;";
    $m = MAIL_TEXT[$lang];
    return '<!DOCTYPE html><html lang="' . h($lang) . '"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">'
        . '<meta name="color-scheme" content="dark"><meta name="supported-color-schemes" content="dark"><title>' . h($title) . '</title>'
        . '<style>@media (max-width:620px){.wrap{width:100%!important}.pad{padding-left:22px!important;padding-right:22px!important}.h1{font-size:28px!important}.btn{display:block!important;margin:0 0 10px!important}}</style></head>'
        . '<body style="margin:0;padding:0;background:#0b0b0d;color:#ffffff;' . $font . '">'
        . '<div style="display:none;max-height:0;overflow:hidden;opacity:0">' . h($preheader) . '</div>'
        . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" bgcolor="#0b0b0d" style="background:#0b0b0d"><tr><td align="center" style="padding:28px 10px">'
        . '<table role="presentation" class="wrap" width="600" cellpadding="0" cellspacing="0" bgcolor="#111114" style="width:600px;max-width:100%;background:#111114;border-radius:22px;overflow:hidden">'
        . '<tr><td height="4" bgcolor="#f43182" style="font-size:0;line-height:4px;background:#f43182">&nbsp;</td></tr>'
        . '<tr><td class="pad" style="padding:28px 40px 4px"><img src="cid:logo" width="130" alt="Clicki" style="display:block;border:0;width:130px;height:auto"></td></tr>'
        . '<tr><td style="padding:8px 0 0"><img src="cid:banner" width="600" alt="" style="display:block;border:0;width:100%;height:auto"></td></tr>'
        . '<tr><td class="pad" style="padding:14px 40px 0"><h1 class="h1" style="margin:0;font-size:34px;line-height:1.15;color:#ffffff;' . $font . '">' . h($title) . '</h1></td></tr>'
        . $body
        . '<tr><td class="pad" style="padding:28px 40px 30px;border-top:1px solid #26262b">'
        . '<p style="margin:0 0 6px;font-size:13px;color:#b9bac0">' . h($m['slogan']) . '</p>'
        . '<p style="margin:0;font-size:13px;line-height:1.7;color:#8b8c93"><a href="' . h(mail_site('/', $lang)) . '" style="color:#f43182;text-decoration:none">clicki.sk</a> &nbsp;·&nbsp; '
        . '<a href="mailto:' . ADMIN_EMAIL . '" style="color:#b9bac0;text-decoration:none">' . ADMIN_EMAIL . '</a> &nbsp;·&nbsp; '
        . '<a href="tel:' . CONTACT_PHONE . '" style="color:#b9bac0;text-decoration:none">' . CONTACT_PHONE_DISPLAY . '</a></p>'
        . ($footnote !== '' ? '<p style="margin:14px 0 0;font-size:11px;line-height:1.6;color:#66676e">' . h($footnote) . '</p>' : '')
        . '</td></tr></table></td></tr></table></body></html>';
}

function mail_button(string $href, string $label, bool $primary): string
{
    return '<a class="btn" href="' . h($href) . '" style="display:inline-block;margin:0 8px 8px 0;padding:14px 24px;border-radius:999px;font-size:14px;font-weight:700;text-align:center;text-decoration:none;'
        . ($primary ? 'background:#f43182;color:#ffffff;border:1px solid #f43182' : 'color:#ffffff;border:1px solid #3a3a41') . '">' . h($label) . '</a>';
}

/** Riadky "názov: hodnota" alebo zoznam s bodkami. */
function mail_block(string $heading, array $rows): string
{
    if (!$rows) return '';
    $html = '<tr><td class="pad" style="padding:24px 40px 0"><p style="margin:0 0 8px;font-size:12px;letter-spacing:2px;text-transform:uppercase;color:#f43182;font-weight:700">' . h($heading) . '</p><table role="presentation" width="100%" cellpadding="0" cellspacing="0">';
    foreach ($rows as $label => $value) {
        $left = is_string($label)
            ? '<td width="34%" valign="top" style="padding:11px 12px 11px 0;border-bottom:1px solid #26262b;font-size:13px;color:#8b8c93">' . h($label) . '</td>'
            : '<td width="20" valign="top" style="padding:11px 0;border-bottom:1px solid #26262b;font-size:14px;color:#f43182">●</td>';
        $html .= '<tr>' . $left . '<td valign="top" style="padding:11px 0;border-bottom:1px solid #26262b;font-size:15px;line-height:1.5;color:#ffffff;word-break:break-word">' . nl2br(h((string)$value)) . '</td></tr>';
    }
    return $html . '</table></td></tr>';
}

/** Meno do oslovenia: odkazy a príliš dlhé texty vynecháme (formulár nesmie poslúžiť na rozosielanie reklamy). */
function mail_name(string $name): string
{
    $name = trim(preg_replace('/\s+/u', ' ', $name));
    return mb_strlen($name) > 40 || preg_match('~https?:|www\.|[<>@/]|\.[a-z]{2,6}\b~i', $name) ? '' : $name;
}

/**
 * Potvrdenie klientovi. $data: name, topics[], budget, selection[], date, time, phone.
 * Voľný text správy sa zámerne neposiela späť.
 */
function mail_client(string $type, string $to, array $data): bool
{
    $lang = current_lang();
    $m = MAIL_TEXT[$lang];
    $x = $m[$type];
    $date = $data['date'] ?? '';
    $time = $data['time'] ?? '';
    $subject = $type === 'booking' ? sprintf($x['subject'], $date, $time) : $x['subject'];
    $intro = $type === 'booking' ? sprintf($x['intro'], $data['phone'] ?? '') : $x['intro'];
    $name = mail_name($data['name'] ?? '');
    $hello = $m['hello'] . ($name !== '' ? ', ' . $name : '') . '.';

    $body = '<tr><td class="pad" style="padding:14px 40px 0"><p style="margin:0 0 6px;font-size:15px;color:#ffffff">' . h($hello) . '</p><p style="margin:0;font-size:15px;line-height:1.7;color:#b9bac0">' . h($intro) . '</p></td></tr>';
    if ($type === 'booking') {
        $body .= '<tr><td class="pad" style="padding:24px 40px 0"><table role="presentation" width="100%" cellpadding="0" cellspacing="0" bgcolor="#1d1218" style="background:#1d1218;border-radius:16px"><tr><td align="center" style="padding:22px">'
            . '<p style="margin:0;font-size:12px;letter-spacing:2px;text-transform:uppercase;color:#f43182;font-weight:700">' . h($m['when']) . '</p>'
            . '<p style="margin:8px 0 0;font-size:32px;font-weight:700;color:#ffffff">' . h($date) . ' · ' . h($time) . '</p></td></tr></table></td></tr>';
    }
    $summary = [];
    if (!empty($data['topics'])) $summary[$m['topics']] = implode(', ', $data['topics']);
    if (!empty($data['budget'])) $summary[$m['budget']] = $data['budget'];
    $body .= mail_block($m['selection'], $data['selection'] ?? $summary);

    if ($type !== 'booking') {
        $body .= '<tr><td class="pad" style="padding:26px 40px 0"><p style="margin:0 0 12px;font-size:12px;letter-spacing:2px;text-transform:uppercase;color:#f43182;font-weight:700">' . h($m['next']) . '</p><table role="presentation" width="100%" cellpadding="0" cellspacing="0">';
        foreach ($m['steps'] as $i => [$head, $desc]) {
            $body .= '<tr><td width="46" valign="top" style="padding:0 0 16px"><table role="presentation" cellpadding="0" cellspacing="0"><tr><td width="32" height="32" align="center" bgcolor="#f43182" style="width:32px;height:32px;border-radius:16px;background:#f43182;color:#ffffff;font-size:14px;font-weight:700">' . ($i + 1) . '</td></tr></table></td>'
                . '<td valign="top" style="padding:0 0 16px"><p style="margin:0;font-size:15px;font-weight:700;color:#ffffff">' . h($head) . '</p><p style="margin:3px 0 0;font-size:13px;line-height:1.6;color:#8b8c93">' . h($desc) . '</p></td></tr>';
        }
        $body .= '</table></td></tr>';
    }
    $body .= '<tr><td class="pad" style="padding:20px 40px 0">' . mail_button('tel:' . CONTACT_PHONE, $m['call'] . ' ' . CONTACT_PHONE_DISPLAY, true)
        . mail_button('https://wa.me/' . CONTACT_WHATSAPP, 'WhatsApp', false) . mail_button(mail_site('/portfolio', $lang), $m['work'], false) . '</td></tr>'
        . '<tr><td class="pad" style="padding:18px 40px 26px"><p style="margin:0;font-size:14px;line-height:1.7;color:#b9bac0">' . h($m['sign']) . '<br><strong style="color:#ffffff">' . h($m['team']) . '</strong></p></td></tr>';

    $text = $x['title'] . "\n\n$hello\n$intro\n\n";
    if ($type === 'booking') $text .= $m['when'] . ": $date $time\n\n";
    foreach ($data['selection'] ?? $summary as $k => $v) $text .= (is_string($k) ? "$k: " : '- ') . "$v\n";
    $text .= "\n" . $m['sign'] . "\n" . $m['team'] . "\n" . CONTACT_PHONE_DISPLAY . " · " . ADMIN_EMAIL . " · https://clicki.sk\n\n" . $m['why'];

    return send_mail($to, $subject, mail_layout($lang, $x['title'], $intro, $body, $m['why']), $text, ADMIN_EMAIL, mail_images());
}

/** Upozornenie pre nás (vždy po slovensky). $rows: názov => hodnota. */
function mail_admin(string $title, array $rows, string $message = '', string $email = '', string $phone = '', array $estimate = []): bool
{
    $rows['Jazyk klienta'] = LANGS[current_lang()]['name'];
    $rows = array_filter($rows, fn($v) => trim((string)$v) !== '');
    $body = mail_block('Kontakt', $rows);
    if ($message !== '') {
        $body .= '<tr><td class="pad" style="padding:24px 40px 0"><p style="margin:0 0 8px;font-size:12px;letter-spacing:2px;text-transform:uppercase;color:#f43182;font-weight:700">Správa</p>'
            . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" bgcolor="#1a1a1f" style="background:#1a1a1f;border-radius:14px"><tr><td style="padding:18px 20px;font-size:14px;line-height:1.7;color:#ffffff;word-break:break-word">' . nl2br(h($message)) . '</td></tr></table></td></tr>';
    }
    $body .= mail_block('Interný odhad (klient ho nevidel)', $estimate);
    $buttons = '';
    if ($phone !== '') $buttons .= mail_button('tel:' . preg_replace('/[^0-9+]/', '', $phone), 'Zavolať ' . $phone, true);
    if ($email !== '') $buttons .= mail_button('mailto:' . $email, 'Odpovedať e-mailom', $phone === '');
    $buttons .= mail_button('https://clicki.sk/admin/messages.php', 'Otvoriť v admine', false);
    $body .= '<tr><td class="pad" style="padding:24px 40px 26px">' . $buttons . '</td></tr>';

    $text = "$title\n\n";
    foreach ($rows as $k => $v) $text .= "$k: $v\n";
    if ($message !== '') $text .= "\n$message\n";
    foreach ($estimate as $k => $v) $text .= (is_string($k) ? "$k: " : '') . "$v\n";

    return send_mail(ADMIN_EMAIL, $title, mail_layout('sk', $title, implode(' · ', array_slice($rows, 0, 3)), $body, ''), $text, $email !== '' ? $email : null, mail_images());
}
