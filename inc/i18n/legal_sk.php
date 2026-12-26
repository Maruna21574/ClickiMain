<?php
/**
 * Právne texty (SK): ochrana osobných údajov a cookies.
 * Sekcia: ['h' => nadpis, 'p' => [odseky], 'ul' => [odrážky], 'p2' => [odseky za odrážkami]] — všetko je voliteľné okrem 'h'.
 * Ak sa na webe zmení, čo sa zbiera alebo ukladá (nový formulár, meranie návštevnosti…), uprav aj tieto texty (SK, CS, EN).
 */
return [
    'privacy' => [
        'meta_title' => 'Ochrana osobných údajov (GDPR) — Clicki',
        'meta_desc' => 'Ako Clicki spracúva osobné údaje: aké údaje zbierame, prečo, na akom základe, komu ich sprístupňujeme, ako dlho ich uchovávame a aké máte práva.',
        'eyebrow' => 'Právne informácie',
        'title' => 'Ochrana osobných údajov',
        'intro' => 'Tu nájdete všetko o tom, aké osobné údaje spracúvame, prečo, ako dlho a aké máte práva podľa nariadenia (EÚ) 2016/679 (GDPR) a zákona č. 18/2018 Z. z. o ochrane osobných údajov.',
        'updated_label' => 'Posledná aktualizácia',
        'updated' => '26. 12. 2026',
        'sections' => [
            [
                'h' => '1. Kto je prevádzkovateľ',
                'p' => ['Prevádzkovateľom vašich osobných údajov je Clicki (ďalej len „my“), digitálne kreatívne štúdio pôsobiace na Slovensku, prevádzkovateľ webu clicki.sk.', 'Vo veciach ochrany údajov nás kontaktujte e-mailom na **info@clicki.sk** alebo telefonicky na **+421 940 391 243**. Zodpovednú osobu (DPO) sme neurčili, pretože nám to zákon neukladá.'],
            ],
            [
                'h' => '2. Kedy údaje získavame',
                'p' => ['Údaje získavame priamo od vás, keď:'],
                'ul' => [
                    'odošlete kontaktný formulár alebo nezáväzný dopyt,',
                    'vyskladáte si ponuku v konfigurátore webu,',
                    'rezervujete si termín konzultácie,',
                    'požiadate o spätné volanie,',
                    'nám napíšete e-mail, správu cez WhatsApp alebo zavoláte,',
                    's nami spolupracujete ako klient (vrátane fotenia).',
                ],
                'p2' => ['Niektoré technické údaje vznikajú automaticky pri návšteve webu.'],
            ],
            [
                'h' => '3. Aké údaje spracúvame, prečo a na akom základe',
                'ul' => [
                    '**Kontaktný formulár a dopyt:** meno, e-mail, telefón, adresa vášho webu, orientačný rozpočet, vybrané služby a text správy. Účel: odpovedať vám a pripraviť ponuku. Základ: opatrenia pred uzavretím zmluvy na vašu žiadosť (čl. 6 ods. 1 písm. b) GDPR) a oprávnený záujem vybaviť dopyt (písm. f)).',
                    '**Konfigurátor ponuky:** typ webu, stránky, funkcie a doplnkové služby, ktoré zvolíte, a kontaktné údaje. Účel: cenová ponuka. Základ: predzmluvné opatrenia (písm. b)).',
                    '**Rezervácia konzultácie:** meno, telefón, e-mail, téma, dátum a čas. Účel: dohodnutie a uskutočnenie konzultácie. Základ: predzmluvné opatrenia (písm. b)).',
                    '**Spätné volanie:** telefónne číslo a prípadne téma. Účel: zavolať vám späť. Základ: vaša žiadosť (písm. b)) a náš oprávnený záujem (písm. f)). Číslo nepoužívame na iný marketing.',
                    '**Spolupráca s klientom:** identifikačné, kontaktné a fakturačné údaje, obsah zmluvy a komunikácie, podklady k projektu. Základ: plnenie zmluvy (písm. b)) a zákonné povinnosti, najmä účtovné a daňové (písm. c)).',
                    '**Fotografie:** pri fotení spracúvame fotografie zachytených osôb. Základ: zmluva o fotení (písm. b)); zverejnenie v portfóliu len na základe súhlasu (písm. a)), ktorý môžete kedykoľvek odvolať.',
                    '**Technické a bezpečnostné údaje:** IP adresa, typ prehliadača a zariadenia, navštívená adresa a čas (serverové záznamy). Na ochranu formulárov pred spamom ukladáme odtlačok (hash) IP adresy. Základ: oprávnený záujem na bezpečnej prevádzke webu (písm. f)).',
                    '**Uplatnenie právnych nárokov:** údaje z komunikácie a zmlúv môžeme použiť na preukázanie alebo obhajobu nárokov (písm. f)).',
                ],
            ],
            [
                'h' => '4. Musíte nám údaje poskytnúť?',
                'p' => ['Poskytnutie údajov je dobrovoľné. Bez údajov označených vo formulári ako povinné (napríklad e-mail alebo telefón) vám však nevieme odpovedať ani pripraviť ponuku. Pri uzavretí zmluvy sú niektoré údaje potrebné pre faktúru a účtovníctvo.', 'Do správ, prosím, neuvádzajte citlivé údaje (napríklad o zdraví) ani heslá. Ak ich pri spolupráci potrebujeme (napríklad prístupy k hostingu), dohodneme bezpečný spôsob odovzdania.'],
            ],
            [
                'h' => '5. Ako dlho údaje uchovávame',
                'ul' => [
                    '**Dopyty, ponuky, rezervácie a žiadosti o volanie,** z ktorých nevznikne spolupráca: najviac 3 roky od poslednej komunikácie.',
                    '**Údaje klientov:** počas spolupráce a potom do uplynutia premlčacích lehôt.',
                    '**Účtovné a daňové doklady:** po dobu, ktorú ukladá zákon (spravidla 10 rokov).',
                    '**Odtlačok IP adresy pri ochrane proti spamu:** krátkodobo, záznamy priebežne mažeme po uplynutí 24 hodín.',
                    '**Serverové záznamy:** podľa nastavenia poskytovateľa hostingu, len po nevyhnutnú dobu.',
                    '**Fotografie v portfóliu:** do odvolania súhlasu.',
                ],
                'p2' => ['Po uplynutí doby údaje vymažeme alebo anonymizujeme. Ak nás požiadate o vymazanie skôr a nič nám v tom nebráni, vymažeme ich.'],
            ],
            [
                'h' => '6. Komu údaje sprístupňujeme',
                'p' => ['Vaše údaje **nepredávame** ani neprenajímame. Prístup k nim môžu mať len v nevyhnutnom rozsahu:'],
                'ul' => [
                    'poskytovateľ webhostingu a e-mailových služieb (Websupport),',
                    'poskytovateľ webových písiem Google Fonts (Google Ireland Limited), ktorému sa pri načítaní stránky prenáša vaša IP adresa a údaje o prehliadači,',
                    'spolupracujúci dodávatelia, ak sa podieľajú na vašej zákazke (napríklad pri fotení fotografka Attelier Kay),',
                    'účtovník, právni a daňoví poradcovia,',
                    'orgány verejnej moci, ak nám to ukladá zákon.',
                ],
                'p2' => ['Dodávatelia, ktorí údaje spracúvajú v našom mene, tak robia na základe zmluvy o spracúvaní údajov. Ich aktuálny zoznam vám poskytneme na požiadanie.'],
            ],
            [
                'h' => '7. Prenos mimo Európskej únie',
                'p' => ['Vaše dopyty uchovávame na serveroch v Európskej únii. Pri službách Google (Google Fonts) a Meta (WhatsApp, Facebook, Instagram) môže dôjsť k prenosu údajov do USA. Tieto spoločnosti sa opierajú o rámec EU–US Data Privacy Framework alebo štandardné zmluvné doložky schválené Európskou komisiou.'],
            ],
            [
                'h' => '8. WhatsApp a sociálne siete',
                'p' => ['Na webe sú len obyčajné odkazy na WhatsApp a sociálne siete. Kým na ne nekliknete, tieto služby o vás cez náš web nič nedostanú. Po kliknutí sa spracúvanie riadi pravidlami príslušnej služby.'],
            ],
            [
                'h' => '9. Cookies a ukladanie v prehliadači',
                'p' => ['Používame len nevyhnutné cookies a jeden technický záznam v úložisku prehliadača. Nemeriame návštevnosť a nepoužívame reklamné nástroje. Podrobný zoznam je na stránke Cookies.'],
            ],
            [
                'h' => '10. Automatizované rozhodovanie a marketing',
                'p' => ['Neprofilujeme vás a nerobíme rozhodnutia založené výlučne na automatizovanom spracúvaní. Orientačná cena v konfigurátore nie je záväzná; ponuku pripravuje človek.', 'Po odoslaní formulára vám príde potvrdzujúci e-mail. Newslettre ani reklamné správy bez vášho súhlasu neposielame.'],
            ],
            [
                'h' => '11. Vaše práva',
                'p' => ['Máte právo:'],
                'ul' => [
                    '**na prístup** k svojim údajom a na ich kópiu,',
                    '**na opravu** nesprávnych alebo doplnenie neúplných údajov,',
                    '**na vymazanie** („právo na zabudnutie“),',
                    '**na obmedzenie** spracúvania,',
                    '**na prenosnosť** údajov, ktoré spracúvame na základe zmluvy alebo súhlasu,',
                    '**namietať** proti spracúvaniu založenému na oprávnenom záujme,',
                    '**odvolať súhlas** kedykoľvek, bez vplyvu na zákonnosť spracúvania pred odvolaním,',
                    '**podať sťažnosť** dozornému orgánu: Úradu na ochranu osobných údajov Slovenskej republiky (dataprotection.gov.sk), prípadne orgánu v krajine vášho bydliska (v Česku uoou.gov.cz).',
                ],
                'p2' => ['Práva uplatníte e-mailom na info@clicki.sk. Uplatnenie je bezplatné. Odpovieme do jedného mesiaca; pri zložitých alebo opakovaných žiadostiach môžeme lehotu predĺžiť o ďalšie dva mesiace a budeme vás o tom informovať. Aby sme údaje nevydali nesprávnej osobe, môžeme vás požiadať o overenie totožnosti.'],
            ],
            [
                'h' => '12. Deti',
                'p' => ['Naše služby sú určené dospelým a firmám. Údaje detí mladších ako 16 rokov cez formuláre vedome nezbierame. Fotografie detí (napríklad pri rodinnom fotení) spracúvame len so súhlasom a za účasti zákonného zástupcu.'],
            ],
            [
                'h' => '13. Zabezpečenie údajov',
                'p' => ['Údaje chránime primeranými opatreniami: šifrovaným spojením (HTTPS), šifrovaným odosielaním e-mailov, prístupom do administrácie len pod heslom s obmedzením neúspešných pokusov, ochranou formulárov proti zneužitiu a priebežnými aktualizáciami.'],
            ],
            [
                'h' => '14. Zmeny tohto dokumentu',
                'p' => ['Dokument aktualizujeme, ak sa zmení spôsob spracúvania alebo legislatíva. Aktuálna verzia je vždy na tejto stránke s dátumom poslednej zmeny.'],
            ],
        ],
        'contact_h' => 'Kontakt vo veci ochrany údajov',
        'contact_p' => 'S otázkami a žiadosťami sa na nás obráťte na adrese:',
        'operator_h' => 'Údaje o prevádzkovateľovi',
    ],

    'cookies' => [
        'meta_title' => 'Cookies na webe: aké používame a prečo | Clicki',
        'meta_desc' => 'Aké cookies a úložisko prehliadača používa web Clicki, na čo slúžia, ako dlho sa uchovávajú a ako ich môžete spravovať alebo vymazať.',
        'eyebrow' => 'Právne informácie',
        'title' => 'Cookies',
        'intro' => 'Cookies sú malé textové súbory, ktoré si web ukladá vo vašom prehliadači. Tu nájdete presný prehľad toho, čo používame, prečo a ako to môžete ovplyvniť.',
        'updated_label' => 'Posledná aktualizácia',
        'updated' => '26. 12. 2026',
        'sections' => [
            [
                'h' => 'Stručne',
                'p' => ['Používame **len nevyhnutné cookies**. Nepoužívame analytické, reklamné ani sledovacie cookies, ani meracie pixely tretích strán. Ak by sme to v budúcnosti zmenili, najprv si vypýtame váš súhlas a túto stránku upravíme.'],
            ],
            [
                'h' => 'Čo sú cookies a podobné technológie',
                'p' => ['Cookie je krátky textový záznam, ktorý prehliadač uloží a pri ďalšej požiadavke pošle späť webu. **Úložisko prehliadača** (localStorage) je podobné, ale údaj sa serveru automaticky neposiela.', 'Podľa dĺžky platnosti rozlišujeme cookies dočasné (zaniknú po zatvorení prehliadača) a trvalé (ostávajú do uplynutia platnosti alebo vymazania). Naše cookies sú vlastné, teda ich nastavuje priamo clicki.sk.'],
            ],
            [
                'h' => 'Prečo nepotrebujeme súhlas',
                'p' => ['Podľa zákona č. 452/2021 Z. z. o elektronických komunikáciách nie je súhlas potrebný na uloženie údajov, ktoré sú nevyhnutné na poskytnutie služby, o ktorú žiadate. Naše záznamy slúžia len na:'],
                'ul' => [
                    'bezpečné odoslanie formulárov a ochranu pred zneužitím,',
                    'zobrazenie potvrdenia po rezervácii,',
                    'prihlásenie správcu do administrácie,',
                    'zapamätanie vašej voľby v cookie lište a zatvorenia ponuky iného jazyka.',
                ],
            ],
            [
                'h' => 'Jazyk stránky',
                'p' => ['Jazyk je určený adresou stránky (slovenčina, /cs/ pre češtinu, /en/ pre angličtinu), na jeho zapamätanie cookie nepoužívame. Ak máte prehliadač v inom jazyku, môžeme vám na základe tohto nastavenia ponúknuť odkaz na českú alebo anglickú verziu. Údaj ostáva vo vašom zariadení, nikam ho neposielame.'],
            ],
            [
                'h' => 'Ako cookies spravovať a vymazať',
                'p' => ['Cookies aj úložisko môžete kedykoľvek vymazať alebo zablokovať v prehliadači:'],
                'ul' => [
                    '**Chrome:** Nastavenia → Súkromie a bezpečnosť → Súbory cookie tretích strán / Vymazať údaje prehliadania',
                    '**Safari (iPhone):** Nastavenia → Aplikácie → Safari → Vymazať históriu a údaje stránok',
                    '**Firefox:** Nastavenia → Súkromie a bezpečnosť → Cookies a údaje stránok',
                    '**Edge:** Nastavenia → Súbory cookie a povolenia lokalít',
                ],
                'p2' => ['Ak zablokujete nevyhnutné cookies, **nebudú fungovať formuláre** (dopyt, ponuka, rezervácia, spätné volanie). Ostatné časti webu si pozriete bez obmedzenia.'],
            ],
            [
                'h' => 'Externé zdroje a odkazy',
                'p' => ['Písma načítavame zo služby Google Fonts. Pri tom sa poskytovateľovi prenáša vaša IP adresa a údaje o prehliadači. Google Fonts podľa poskytovateľa neukladá cookies.', 'Odkazy na WhatsApp, sociálne siete a weby klientov vedú mimo náš web. Po kliknutí platia pravidlá cookies danej služby.'],
            ],
        ],
        'table_h' => 'Zoznam cookies a záznamov',
        'table_cols' => ['Názov', 'Účel', 'Typ', 'Platnosť'],
        'table' => [
            ['PHPSESSID', 'Udržiava vašu návštevu: bezpečnostný token formulárov, ochrana proti spamu, potvrdenie rezervácie, prihlásenie správcu.', 'Nevyhnutné cookie', 'Do zatvorenia prehliadača'],
            ['clicki_consent', 'Vaša voľba v cookie lište, aby sa nezobrazovala pri každej návšteve.', 'Nevyhnutné cookie', '12 mesiacov'],
            ['clicki-lang-hint', 'Pamätá si, že ste zatvorili alebo použili ponuku inej jazykovej verzie.', 'Úložisko prehliadača', 'Do vymazania'],
        ],
        'settings_h' => 'Nastavenia',
        'settings_p' => 'Svoju voľbu v cookie lište môžete kedykoľvek zmeniť:',
        'settings_btn' => 'Zmeniť nastavenia cookies',
        'privacy_link' => 'Ochrana osobných údajov',
    ],
];
