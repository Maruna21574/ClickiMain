<?php
/**
 * Právne texty (CS): ochrana osobných údajov a cookies.
 * Sekcia: ['h' => nadpis, 'p' => [odseky], 'ul' => [odrážky]] — všetko je voliteľné okrem 'h'.
 * Pri zmene legal_sk.php uprav aj tento súbor.
 */
return [
    'privacy' => [
        'meta_title' => 'Ochrana osobních údajů (GDPR) — Clicki',
        'meta_desc' => 'Jak Clicki zpracovává osobní údaje: jaké údaje sbíráme, proč, jak dlouho je uchováváme a jaká máte práva.',
        'eyebrow' => 'Právní informace',
        'title' => 'Ochrana osobních údajů',
        'intro' => 'Vaše soukromí bereme vážně. Na této stránce se dozvíte, jaké osobní údaje zpracováváme, proč to děláme, jak dlouho je uchováváme a jak se můžete domáhat svých práv podle nařízení GDPR.',
        'updated_label' => 'Poslední aktualizace',
        'updated' => '10. 10. 2026',
        'sections' => [
            [
                'h' => '1. Kdo je správce',
                'p' => ['Správcem osobních údajů je Clicki (dále jen „my“). Kontaktovat nás můžete kdykoliv na e-mailu uvedeném níže.'],
            ],
            [
                'h' => '2. Jaké údaje zpracováváme a proč',
                'p' => ['Zpracováváme jen údaje, které potřebujeme pro konkrétní účel:'],
                'ul' => [
                    '**Kontaktní formulář a žádost o nabídku:** jméno, e-mail, telefon (nepovinné), adresa vašeho webu (nepovinné), rozpočet (nepovinné) a text zprávy. Používáme je k tomu, abychom vám odpověděli a připravili nabídku. Právní základ: opatření před uzavřením smlouvy na vaši žádost a náš oprávněný zájem odpovídat na poptávky.',
                    '**Konfigurátor nabídky:** volby, které si vyberete, spolu s kontaktními údaji, které vyplníte. Slouží k přípravě cenové nabídky.',
                    '**E-mailová komunikace:** obsah a údaje z korespondence s námi, abychom mohli vyřídit váš požadavek.',
                    '**Technické údaje:** při návštěvě webu server automaticky zaznamená technické údaje (např. IP adresa, typ prohlížeče, čas přístupu). Používáme je k zabezpečení a správné funkci webu.',
                ],
            ],
            [
                'h' => '3. Jak dlouho údaje uchováváme',
                'ul' => [
                    'Údaje z poptávek uchováváme po dobu potřebnou k vyřízení poptávky a následně nejvýše 3 roky, pokud z nich nevznikne smluvní vztah.',
                    'Pokud se stanete naším klientem, údaje uchováváme po dobu trvání spolupráce a dále po dobu, kterou nám ukládají právní předpisy (např. účetní doklady).',
                    'Technické záznamy serveru uchováváme jen po nezbytnou dobu.',
                ],
            ],
            [
                'h' => '4. Komu údaje zpřístupňujeme',
                'p' => ['Vaše údaje neprodáváme. Mohou je zpracovávat jen naši dodavatelé, kteří nám pomáhají s provozem, a to na základě smlouvy a v nezbytném rozsahu:'],
                'ul' => [
                    'poskytovatel hostingu a e-mailových služeb,',
                    'poskytovatel webových písem (Google Fonts), kterému se při načítání stránky přenáší vaše IP adresa,',
                    'účetní nebo jiní poradci, pokud je to potřeba k plnění našich zákonných povinností.',
                ],
            ],
            [
                'h' => '5. Cookies',
                'p' => ['Web používá jen nezbytné cookies potřebné pro jeho fungování. Podrobnosti najdete na stránce Cookies.'],
            ],
            [
                'h' => '6. Vaše práva',
                'p' => ['Podle GDPR máte právo:'],
                'ul' => [
                    'požádat o přístup ke svým údajům a získat jejich kopii,',
                    'požádat o opravu nepřesných údajů,',
                    'požádat o výmaz údajů („právo být zapomenut“), pokud pro jejich zpracování nemáme důvod,',
                    'požádat o omezení zpracování nebo vznést námitku proti zpracování založenému na oprávněném zájmu,',
                    'požádat o přenositelnost údajů,',
                    'kdykoliv odvolat souhlas, pokud je zpracování založeno na souhlasu,',
                    'podat stížnost u dozorového úřadu, kterým je Úrad na ochranu osobných údajov Slovenskej republiky (dataprotection.gov.sk).',
                ],
                'p2' => ['Svá práva můžete uplatnit e-mailem na adrese uvedené níže. Odpovíme vám bez zbytečného odkladu, nejpozději do jednoho měsíce.'],
            ],
            [
                'h' => '7. Zabezpečení údajů',
                'p' => ['Údaje chráníme přiměřenými technickými a organizačními opatřeními: šifrovaným spojením (HTTPS), omezeným přístupem a pravidelnými aktualizacemi systému.'],
            ],
            [
                'h' => '8. Změny tohoto dokumentu',
                'p' => ['Tento dokument můžeme aktualizovat, pokud se změní způsob zpracování údajů nebo legislativa. Aktuální verze je vždy zveřejněna na této stránce.'],
            ],
        ],
        'contact_h' => 'Kontakt ve věci ochrany údajů',
        'contact_p' => 'S dotazy k ochraně osobních údajů se na nás můžete obrátit na adrese:',
        'operator_h' => 'Údaje o správci',
    ],

    'cookies' => [
        'meta_title' => 'Cookies na webu: jaké používáme a proč | Clicki',
        'meta_desc' => 'Jaké cookies používá web Clicki, k čemu slouží, jak dlouho se uchovávají a jak je můžete spravovat.',
        'eyebrow' => 'Právní informace',
        'title' => 'Cookies',
        'intro' => 'Cookies jsou malé textové soubory, které si web ukládá ve vašem prohlížeči. Některé jsou nezbytné k tomu, aby web fungoval, jiné slouží například k měření návštěvnosti. Tady najdete přehled toho, co používáme my.',
        'updated_label' => 'Poslední aktualizace',
        'updated' => '10. 10. 2026',
        'sections' => [
            [
                'h' => 'Co používáme',
                'p' => ['Používáme **jen nezbytné cookies**. Nepoužíváme žádné analytické, reklamní ani sledovací cookies třetích stran. Pokud bychom to v budoucnu změnili, nejdřív vás požádáme o souhlas.'],
            ],
            [
                'h' => 'Co jsou nezbytné cookies',
                'p' => ['Bez těchto cookies by web nefungoval správně, proto k jejich použití není potřeba souhlas. Slouží například k zapamatování zvoleného jazyka a k ochraně formulářů před zneužitím.'],
            ],
            [
                'h' => 'Jak cookies spravovat',
                'p' => ['Cookies můžete kdykoliv smazat nebo zablokovat v nastavení svého prohlížeče. Pokud zablokujete nezbytné cookies, některé části webu (například odesílání formulářů nebo přepínání jazyka) nemusí fungovat správně.', 'Svou volbu v cookie liště můžete kdykoliv změnit tlačítkem níže na této stránce.'],
            ],
            [
                'h' => 'Externí zdroje',
                'p' => ['K zobrazení písma načítáme soubory z Google Fonts. Při jejich načtení se vaše IP adresa přenáší poskytovateli služby. Nejde o cookies, ale z hlediska ochrany údajů o tom chceme transparentně informovat. Podrobnosti jsou v dokumentu o ochraně osobních údajů.'],
            ],
        ],
        'table_h' => 'Seznam cookies',
        'table_cols' => ['Název', 'Účel', 'Typ', 'Platnost'],
        'table' => [
            ['PHPSESSID', 'Udržuje vaši návštěvu: pamatuje si zvolený jazyk a chrání formuláře před zneužitím (bezpečnostní token).', 'Nezbytné', 'Do zavření prohlížeče'],
            ['clicki_consent', 'Uchovává vaši volbu v cookie liště, aby se vám nezobrazovala při každé návštěvě.', 'Nezbytné', '12 měsíců'],
        ],
        'settings_h' => 'Nastavení',
        'settings_p' => 'Svou volbu můžete kdykoliv změnit:',
        'settings_btn' => 'Změnit nastavení cookies',
        'privacy_link' => 'Ochrana osobních údajů',
    ],
];
