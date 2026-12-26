<?php
/**
 * Voľby konfigurátora na stránke "Získať ponuku" (ponuka.php) + interný cenník.
 * Návštevník ceny NEVIDÍ — slúžia len na orientačný odhad, ktorý príde adminovi
 * spolu s dopytom (Správy v administrácii + e-mail). Ceny sú v eurách.
 *
 * 'from' => true  = pri položke sa zobrazí "od" (cena závisí od rozsahu)
 * 'types'         = pre ktoré typy projektu sa skupina funkcií zobrazí
 */

return [
    // horná hranica odhadu = súčet × range_factor (napr. 790 € → 790 – 950 €)
    'range_factor' => 1.2,

    'note' => [
        'sk' => 'Cenovú ponuku pripravíme na mieru podľa vášho výberu — nezáväzne a zadarmo. Nie ste si istí? Nevadí, doladíme to spolu.',
        'en' => 'We\'ll prepare a tailored quote based on your choices — free and with no obligation. Not sure yet? No problem, we\'ll work it out together.', 'cs' => 'Cenovou nabídku připravíme na míru podle vašeho výběru — nezávazně a zdarma. Nejste si jistí? Nevadí, doladíme to spolu.',
    ],

    'types' => [
        'landing' => [
            'label' => ['sk' => 'Jednostránkový web', 'en' => 'One-page website', 'cs' => 'Jednostránkový web'],
            'desc' => ['sk' => 'Všetko na jednej stránke, ktorou sa skroluje. Na jednu službu, produkt či akciu.', 'en' => 'Everything on one scrolling page. For one service, product or campaign.', 'cs' => 'Vše na jedné stránce, kterou se posouvá. Na jednu službu, produkt či akci.'],
            'price' => 390, 'icon' => 'layers',
        ],
        'web' => [
            'label' => ['sk' => 'Firemný web', 'en' => 'Business website', 'cs' => 'Firemní web'],
            'desc' => ['sk' => 'Web s menu a viacerými stránkami (O nás, Služby, Kontakt…), ktorý si viete sami upravovať.', 'en' => 'A website with a menu and several pages (About, Services, Contact…) that you can edit yourself.', 'cs' => 'Web s menu a více stránkami (O nás, Služby, Kontakt…), který si sami upravíte.'],
            'price' => 790, 'icon' => 'globe',
            'pages' => ['included' => 5, 'max' => 30, 'per_page' => 60],
        ],
        'eshop' => [
            'label' => ['sk' => 'E-shop', 'en' => 'E-shop', 'cs' => 'E-shop'],
            'desc' => ['sk' => 'Internetový obchod s košíkom, objednávkami a správou produktov.', 'en' => 'An online store with a cart, orders and product management.', 'cs' => 'Internetový obchod s košíkem, objednávkami a správou produktů.'],
            'price' => 1490, 'icon' => 'trending-up',
            'products' => true,
        ],
        'custom' => [
            'label' => ['sk' => 'Web / aplikácia na mieru', 'en' => 'Custom website / app', 'cs' => 'Web / aplikace na míru'],
            'desc' => ['sk' => 'Rezervácie, klientska zóna, interný systém — riešenie presne podľa vás.', 'en' => 'Bookings, client zone, internal system — built exactly for you.', 'cs' => 'Rezervace, klientská zóna, interní systém — řešení přesně podle vás.'],
            'price' => 2490, 'icon' => 'code', 'from' => true,
        ],
    ],

    'products' => [
        'small' => ['label' => ['sk' => 'Do 50 produktov', 'en' => 'Up to 50 products', 'cs' => 'Do 50 produktů'], 'price' => 0],
        'medium' => ['label' => ['sk' => '50 – 500 produktov', 'en' => '50 – 500 products', 'cs' => '50 – 500 produktů'], 'price' => 190],
        'large' => ['label' => ['sk' => 'Viac ako 500 produktov', 'en' => 'More than 500 products', 'cs' => 'Více než 500 produktů'], 'price' => 390],
    ],

    // stránky, ktoré si návštevník zaklikne; ich počet určuje cenu firemného webu
    'page_list' => [
        'home' => ['label' => ['sk' => 'Domov', 'en' => 'Home', 'cs' => 'Domů'], 'default' => true],
        'about' => ['label' => ['sk' => 'O nás', 'en' => 'About us', 'cs' => 'O nás'], 'default' => true],
        'services' => ['label' => ['sk' => 'Služby', 'en' => 'Services', 'cs' => 'Služby'], 'default' => true],
        'contact' => ['label' => ['sk' => 'Kontakt', 'en' => 'Contact', 'cs' => 'Kontakt'], 'default' => true],
        'gallery' => ['label' => ['sk' => 'Galéria', 'en' => 'Gallery', 'cs' => 'Galerie'], 'default' => true],
        'pricing' => ['label' => ['sk' => 'Cenník', 'en' => 'Pricing', 'cs' => 'Ceník']],
        'references' => ['label' => ['sk' => 'Referencie', 'en' => 'References', 'cs' => 'Reference']],
        'team' => ['label' => ['sk' => 'Náš tím', 'en' => 'Our team', 'cs' => 'Náš tým']],
        'faq' => ['label' => ['sk' => 'Časté otázky', 'en' => 'FAQ', 'cs' => 'Časté dotazy']],
        'career' => ['label' => ['sk' => 'Kariéra', 'en' => 'Careers', 'cs' => 'Kariéra']],
        'downloads' => ['label' => ['sk' => 'Na stiahnutie', 'en' => 'Downloads', 'cs' => 'Ke stažení']],
        'events' => ['label' => ['sk' => 'Podujatia', 'en' => 'Events', 'cs' => 'Akce']],
    ],

    // ceny pri voľbách 'gallery', 'reviews', 'map', 'chat', 'calculator', 'payments', 'analytics',
    // 'video', 'social', 'domain' a 'migration' sú orientačné návrhy — upravte podľa seba
    'feature_groups' => [
        'eshop' => [
            'label' => ['sk' => 'Čo má váš e-shop vedieť', 'en' => 'What should your shop do', 'cs' => 'Co má váš e-shop umět'],
            'types' => ['eshop'],
            'items' => [
                'payment' => [
                    'label' => ['sk' => 'Platba kartou online', 'en' => 'Online card payment', 'cs' => 'Platba kartou online'],
                    'desc' => ['sk' => 'Zákazník zaplatí hneď v e-shope kartou, Apple Pay alebo Google Pay.', 'en' => 'Customers pay right in the shop by card, Apple Pay or Google Pay.', 'cs' => 'Zákazník zaplatí hned v e-shopu kartou, Apple Pay nebo Google Pay.'],
                    'price' => 250,
                ],
                'invoices' => [
                    'label' => ['sk' => 'Automatické faktúry', 'en' => 'Automatic invoices', 'cs' => 'Automatické faktury'],
                    'desc' => ['sk' => 'Faktúra sa po objednávke sama vytvorí a odošle (SuperFaktúra, iDoklad).', 'en' => 'An invoice is created and sent after each order (SuperFaktúra, iDoklad).', 'cs' => 'Faktura se po objednávce sama vytvoří a odešle (SuperFaktúra, iDoklad).'],
                    'price' => 190,
                ],
                'shipping' => [
                    'label' => ['sk' => 'Doručenie a výdajné miesta', 'en' => 'Delivery and pickup points', 'cs' => 'Doručení a výdejní místa'],
                    'desc' => ['sk' => 'Zákazník si vyberie kuriéra alebo výdajné miesto (Packeta, DPD, SPS).', 'en' => 'Customers choose a courier or pickup point (Packeta, DPD, SPS).', 'cs' => 'Zákazník si vybere kurýra nebo výdejní místo (Zásilkovna, DPD, PPL).'],
                    'price' => 190,
                ],
                'variants' => [
                    'label' => ['sk' => 'Veľkosti, farby a iné varianty', 'en' => 'Sizes, colours and variants', 'cs' => 'Velikosti, barvy a jiné varianty'],
                    'desc' => ['sk' => 'Jeden produkt vo viacerých prevedeniach, každé so svojou cenou a skladom.', 'en' => 'One product in several versions, each with its own price and stock.', 'cs' => 'Jeden produkt ve více provedeních, každé se svou cenou a skladem.'],
                    'price' => 150,
                ],
                'coupons' => [
                    'label' => ['sk' => 'Zľavové kupóny a akcie', 'en' => 'Discount codes and sales', 'cs' => 'Slevové kupóny a akce'],
                    'desc' => ['sk' => 'Kódy na zľavu, akciové ceny a doprava zadarmo od určitej sumy.', 'en' => 'Discount codes, sale prices and free shipping over a set amount.', 'cs' => 'Slevové kódy, akční ceny a doprava zdarma od určité částky.'],
                    'price' => 120,
                ],
                'accounts' => [
                    'label' => ['sk' => 'Zákaznícke účty', 'en' => 'Customer accounts', 'cs' => 'Zákaznické účty'],
                    'desc' => ['sk' => 'Zákazník sa prihlási, vidí svoje objednávky a nemusí vypĺňať údaje znova.', 'en' => 'Customers log in, see their orders and do not retype their details.', 'cs' => 'Zákazník se přihlásí, vidí své objednávky a nemusí vyplňovat údaje znovu.'],
                    'price' => 180,
                ],
                'import' => [
                    'label' => ['sk' => 'Hromadné nahratie produktov', 'en' => 'Bulk product import', 'cs' => 'Hromadné nahrání produktů'],
                    'desc' => ['sk' => 'Produkty nahráte naraz z Excelu alebo od dodávateľa, nie po jednom.', 'en' => 'Upload products at once from Excel or a supplier, not one by one.', 'cs' => 'Produkty nahrajete najednou z Excelu nebo od dodavatele, ne po jednom.'],
                    'price' => 220,
                ],
                'feeds' => [
                    'label' => ['sk' => 'Heureka a Google Nákupy', 'en' => 'Heureka and Google Shopping', 'cs' => 'Heureka a Google Nákupy'],
                    'desc' => ['sk' => 'Vaše produkty sa zobrazia v porovnávačoch cien.', 'en' => 'Your products appear on price comparison sites.', 'cs' => 'Vaše produkty se zobrazí ve srovnávačích cen.'],
                    'price' => 150,
                ],
                'erp' => [
                    'label' => ['sk' => 'Prepojenie so skladom', 'en' => 'Warehouse integration', 'cs' => 'Propojení se skladem'],
                    'desc' => ['sk' => 'E-shop si sám vymieňa zásoby a objednávky s vaším skladovým alebo účtovným programom.', 'en' => 'The shop syncs stock and orders with your warehouse or accounting software.', 'cs' => 'E-shop si sám vyměňuje zásoby a objednávky s vaším skladovým nebo účetním programem.'],
                    'price' => 450, 'from' => true,
                ],
            ],
        ],
        'features' => [
            'label' => ['sk' => 'Čo má web vedieť', 'en' => 'What should the website do', 'cs' => 'Co má web umět'],
            'types' => ['landing', 'web', 'eshop', 'custom'],
            'items' => [
                'booking' => [
                    'label' => ['sk' => 'Online rezervácie', 'en' => 'Online booking', 'cs' => 'Online rezervace'],
                    'desc' => ['sk' => 'Zákazník si sám vyberie voľný termín, vy dostanete upozornenie.', 'en' => 'Customers pick a free slot themselves and you get notified.', 'cs' => 'Zákazník si sám vybere volný termín, vy dostanete upozornění.'],
                    'price' => 490,
                ],
                'blog' => [
                    'label' => ['sk' => 'Blog / novinky', 'en' => 'Blog / news', 'cs' => 'Blog / novinky'],
                    'desc' => ['sk' => 'Sami pridávate články a oznamy. Pomáha to aj v Google.', 'en' => 'You publish articles and news yourself. It also helps on Google.', 'cs' => 'Sami přidáváte články a oznámení. Pomáhá to i v Googlu.'],
                    'price' => 150,
                ],
                'gallery' => [
                    'label' => ['sk' => 'Fotogaléria', 'en' => 'Photo gallery', 'cs' => 'Fotogalerie'],
                    'desc' => ['sk' => 'Albumy s fotkami, ktoré si viete sami dopĺňať.', 'en' => 'Photo albums you can fill yourself.', 'cs' => 'Alba s fotkami, která si sami doplníte.'],
                    'price' => 120,
                ],
                'reviews' => [
                    'label' => ['sk' => 'Recenzie zákazníkov', 'en' => 'Customer reviews', 'cs' => 'Recenze zákazníků'],
                    'desc' => ['sk' => 'Hodnotenia z Google alebo vlastné referencie priamo na webe.', 'en' => 'Google ratings or your own testimonials on the site.', 'cs' => 'Hodnocení z Googlu nebo vlastní reference přímo na webu.'],
                    'price' => 90,
                ],
                'map' => [
                    'label' => ['sk' => 'Mapa a otváracie hodiny', 'en' => 'Map and opening hours', 'cs' => 'Mapa a otevírací doba'],
                    'desc' => ['sk' => 'Zákazník hneď vidí, kde vás nájde a kedy máte otvorené.', 'en' => 'Visitors see where you are and when you are open.', 'cs' => 'Zákazník hned vidí, kde vás najde a kdy máte otevřeno.'],
                    'price' => 50,
                ],
                'chat' => [
                    'label' => ['sk' => 'Rýchly kontakt (chat, WhatsApp)', 'en' => 'Quick contact (chat, WhatsApp)', 'cs' => 'Rychlý kontakt (chat, WhatsApp)'],
                    'desc' => ['sk' => 'Tlačidlo, cez ktoré vám návštevník napíše alebo zavolá jedným ťuknutím.', 'en' => 'A button to message or call you with one tap.', 'cs' => 'Tlačítko, přes které vám návštěvník napíše nebo zavolá jedním klepnutím.'],
                    'price' => 60,
                ],
                'calculator' => [
                    'label' => ['sk' => 'Cenová kalkulačka', 'en' => 'Price calculator', 'cs' => 'Cenová kalkulačka'],
                    'desc' => ['sk' => 'Návštevník si naklikáva, čo chce, podobne ako na tejto stránke.', 'en' => 'Visitors click together what they want, like on this page.', 'cs' => 'Návštěvník si nakliká, co chce, podobně jako na této stránce.'],
                    'price' => 350, 'from' => true,
                ],
                'payments' => [
                    'label' => ['sk' => 'Platby cez web', 'en' => 'Payments on the website', 'cs' => 'Platby přes web'],
                    'desc' => ['sk' => 'Zálohy, vstupenky alebo služby zaplatené kartou aj bez e-shopu.', 'en' => 'Deposits, tickets or services paid by card, no shop needed.', 'cs' => 'Zálohy, vstupenky nebo služby zaplacené kartou i bez e-shopu.'],
                    'price' => 250,
                ],
                'newsletter' => [
                    'label' => ['sk' => 'Newsletter', 'en' => 'Newsletter', 'cs' => 'Newsletter'],
                    'desc' => ['sk' => 'Návštevník vám nechá e-mail a vy mu posielate novinky a akcie.', 'en' => 'Visitors leave their e-mail and you send them news and offers.', 'cs' => 'Návštěvník vám nechá e-mail a vy mu posíláte novinky a akce.'],
                    'price' => 120,
                ],
                'members' => [
                    'label' => ['sk' => 'Prihlásenie pre klientov', 'en' => 'Client login', 'cs' => 'Přihlášení pro klienty'],
                    'desc' => ['sk' => 'Uzavretá časť webu, kde klient po prihlásení vidí svoje veci.', 'en' => 'A private area where logged-in clients see their own things.', 'cs' => 'Uzavřená část webu, kde klient po přihlášení vidí své věci.'],
                    'price' => 390,
                ],
                'analytics' => [
                    'label' => ['sk' => 'Sledovanie návštevnosti', 'en' => 'Visitor statistics', 'cs' => 'Sledování návštěvnosti'],
                    'desc' => ['sk' => 'Uvidíte, koľko ľudí príde, odkiaľ a na čo klikajú.', 'en' => 'See how many people come, from where and what they click.', 'cs' => 'Uvidíte, kolik lidí přijde, odkud a na co klikají.'],
                    'price' => 60,
                ],
                'animations' => [
                    'label' => ['sk' => 'Výraznejší dizajn a animácie', 'en' => 'Standout design and animations', 'cs' => 'Výraznější design a animace'],
                    'desc' => ['sk' => 'Pohyblivé prvky a efekty, aby web zaujal na prvý pohľad.', 'en' => 'Moving elements and effects so the site stands out.', 'cs' => 'Pohyblivé prvky a efekty, aby web zaujal na první pohled.'],
                    'price' => 290,
                ],
            ],
        ],
        'content' => [
            'label' => ['sk' => 'S čím vám pomôžeme', 'en' => 'What we can help with', 'cs' => 'S čím vám pomůžeme'],
            'types' => ['landing', 'web', 'eshop', 'custom'],
            'items' => [
                'copywriting' => [
                    'label' => ['sk' => 'Napíšeme vám texty', 'en' => 'We write your texts', 'cs' => 'Napíšeme vám texty'],
                    'desc' => ['sk' => 'Nemusíte nič písať, texty pripravíme podľa krátkeho rozhovoru.', 'en' => 'No writing on your side, we prepare the texts after a short chat.', 'cs' => 'Nemusíte nic psát, texty připravíme podle krátkého rozhovoru.'],
                    'price' => 190,
                ],
                'photos' => [
                    'label' => ['sk' => 'Profesionálne fotky', 'en' => 'Professional photos', 'cs' => 'Profesionální fotky'],
                    'desc' => ['sk' => 'Nafotíme vás, priestory alebo produkty (s Attelier Kay).', 'en' => 'We photograph you, your space or products (with Attelier Kay).', 'cs' => 'Nafotíme vás, prostory nebo produkty (s Attelier Kay).'],
                    'price' => 190, 'from' => true,
                ],
                'video' => [
                    'label' => ['sk' => 'Krátke video', 'en' => 'Short video', 'cs' => 'Krátké video'],
                    'desc' => ['sk' => 'Video o firme alebo produkte na web a sociálne siete.', 'en' => 'A video about your business or product for web and social media.', 'cs' => 'Video o firmě nebo produktu na web a sociální sítě.'],
                    'price' => 290, 'from' => true,
                ],
                'logo' => [
                    'label' => ['sk' => 'Logo a firemné farby', 'en' => 'Logo and brand colours', 'cs' => 'Logo a firemní barvy'],
                    'desc' => ['sk' => 'Ak ešte nemáte logo alebo ho chcete obnoviť, vrátane farieb a písma.', 'en' => 'A new or refreshed logo including colours and fonts.', 'cs' => 'Pokud ještě nemáte logo nebo ho chcete obnovit, včetně barev a písma.'],
                    'price' => 290,
                ],
                'seo' => [
                    'label' => ['sk' => 'Aby vás našli na Google (SEO)', 'en' => 'Get found on Google (SEO)', 'cs' => 'Aby vás našli na Googlu (SEO)'],
                    'desc' => ['sk' => 'SEO znamená upraviť web tak, aby sa zobrazil, keď ľudia hľadajú vaše služby.', 'en' => 'SEO means preparing the site to show up when people search for your services.', 'cs' => 'SEO znamená upravit web tak, aby se zobrazil, když lidé hledají vaše služby.'],
                    'price' => 190,
                ],
                'social' => [
                    'label' => ['sk' => 'Grafika na sociálne siete', 'en' => 'Social media graphics', 'cs' => 'Grafika na sociální sítě'],
                    'desc' => ['sk' => 'Profilové a úvodné obrázky a šablóny príspevkov v štýle webu.', 'en' => 'Profile and cover images and post templates matching the site.', 'cs' => 'Profilové a úvodní obrázky a šablony příspěvků ve stylu webu.'],
                    'price' => 150,
                ],
                'domain' => [
                    'label' => ['sk' => 'Doména a hosting', 'en' => 'Domain and hosting', 'cs' => 'Doména a hosting'],
                    'desc' => ['sk' => 'Vybavíme adresu webu (napr. vasafirma.sk) a miesto, kde bude web bežať.', 'en' => 'We arrange the web address and the server your site runs on.', 'cs' => 'Zařídíme adresu webu (např. vasefirma.cz) a místo, kde web poběží.'],
                    'price' => 60,
                ],
                'migration' => [
                    'label' => ['sk' => 'Presun zo starého webu', 'en' => 'Move from your old website', 'cs' => 'Přesun ze starého webu'],
                    'desc' => ['sk' => 'Prenesieme texty a fotky a postaráme sa, aby ste neprišli o pozície v Google.', 'en' => 'We move texts and photos and keep your Google rankings.', 'cs' => 'Přeneseme texty a fotky a postaráme se, abyste nepřišli o pozice v Googlu.'],
                    'price' => 150, 'from' => true,
                ],
            ],
        ],
    ],

    'languages' => [
        'per' => 250,
        'options' => [
            0 => ['sk' => 'Iba slovenčina', 'en' => 'Slovak only', 'cs' => 'Jen jeden jazyk'],
            1 => ['sk' => '+1 jazyk', 'en' => '+1 language', 'cs' => '+1 jazyk'],
            2 => ['sk' => '+2 jazyky', 'en' => '+2 languages', 'cs' => '+2 jazyky'],
            3 => ['sk' => '+3 jazyky', 'en' => '+3 languages', 'cs' => '+3 jazyky'],
        ],
    ],

    // mesačné platby — správa webu
    'care' => [
        'none' => ['label' => ['sk' => 'Bez správy', 'en' => 'No maintenance', 'cs' => 'Bez správy'], 'desc' => ['sk' => 'Web si spravujete sami.', 'en' => 'You manage the website yourself.', 'cs' => 'Web si spravujete sami.'], 'price' => 0],
        'start' => ['label' => ['sk' => 'Správa Štart', 'en' => 'Care Start', 'cs' => 'Správa Start'], 'desc' => ['sk' => 'Aktualizácie, zálohy, bezpečnosť, 1 h úprav mesačne.', 'en' => 'Updates, backups, security, 1 h of edits a month.', 'cs' => 'Aktualizace, zálohy, bezpečnost, 1 h úprav měsíčně.'], 'price' => 29],
        'pro' => ['label' => ['sk' => 'Správa Pro', 'en' => 'Care Pro', 'cs' => 'Správa Pro'], 'desc' => ['sk' => 'Všetko zo Štartu + 3 h úprav, sledovanie rýchlosti a SEO.', 'en' => 'Everything in Start + 3 h of edits, speed and SEO monitoring.', 'cs' => 'Vše ze Startu + 3 h úprav, sledování rychlosti a SEO.'], 'price' => 59],
    ],

    'express' => [
        'factor' => 0.25,
        'label' => ['sk' => 'Expresné dodanie (prednostne, do 2 týždňov)', 'en' => 'Express delivery (priority, within 2 weeks)', 'cs' => 'Expresní dodání (přednostně, do 2 týdnů)'],
    ],
];
