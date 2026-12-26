<?php
/**
 * České texty kategórií, projektov a článkov — jednorazovo ich doplní migrácia databázy (inc/db.php, verzia 8).
 * Potom sa spravujú v administrácii (polia "CZ"); úprava tohto súboru už databázu nezmení.
 */

return [
    'categories' => [
        'web' => 'Weby a aplikace',
        'socialne-siete' => 'Sociální sítě',
        'grafika' => 'Grafický design',
        'foto' => 'Fotografie',
    ],

    'projects' => [
        'orvex-mt-eshop' => [
            'title' => 'ORVEX MT — e-shop pro lesní techniku',
            'summary' => 'E-shop s více než 2 600 náhradními díly pro lesní techniku, s vyhledáváním podle katalogového čísla.',
            'description' => <<<'TXT'
ORVEX MT je slovenská firma z Bystričky u Martina, která od roku 1991 dodává lesní kolovou techniku, náhradní díly, sněhové řetězy, hydraulická čerpadla a lanové úvazky. Jejími zákazníky jsou profesionálové v lesnictví a při těžbě dřeva. Když jim stroj stojí, potřebují najít konkrétní díl co nejrychleji. Pro firmu jsme navrhli a naprogramovali nový web s e-shopem na míru.

Jádrem webu je katalog s více než 2 600 produkty ve 12 kategoriích, jako jsou filtry, hydraulika a ventily, ložiska, těsnění, hřídele a převody nebo brzdy. Zákazník hledá přímo v hlavičce podle názvu nebo katalogového čísla. V katalogu může produkty filtrovat podle kategorie, řadit je a u každé kategorie vidí počet produktů.

Detail produktu ukazuje fotografii, katalogový kód, cenu s DPH i bez ní, stav skladu s počtem kusů a výběr množství. Pod ním jsou podobné produkty ze stejné kategorie a formulář pro poptávku k danému produktu, přes který si zákazník vyžádá cenovou nabídku nebo technickou radu. Nákup dokončí přes košík.

Součástí webu jsou i stránky o firmě, kontakt s firemními údaji, obchodní podmínky, reklamační řád a PDF formuláře ke stažení (odstoupení od smlouvy, reklamace). Kontaktní formuláře mají ochranu proti spamu bez otravné CAPTCHA. Cookie lišta v souladu s GDPR umožňuje samostatně povolit analytické a marketingové cookies.

Vizuál staví na firemní zelené barvě a jednoduché, přehledné typografii. Web je plně responzivní, takže se dá pohodlně používat i na telefonu přímo v terénu.
TXT,
        ],
        'cool-comfort-klimatizacie' => [
            'title' => 'COOL Comfort — web montážníka klimatizací',
            'summary' => 'Firemní web pro získávání poptávek, s kalkulačkou výkonu a ceny klimatizace a galerií montáží.',
            'description' => <<<'TXT'
COOL Comfort montuje, servisuje a čistí klimatizace v Michalovcích a okolí. Klimatizace jsou sezónní služba a zákazníci je hledají hlavně tehdy, když přijdou vedra. Web proto musí být na Googlu rychle k nalezení a návštěvníka co nejdříve přivést k telefonátu nebo poptávce. Pro firmu jsme navrhli a naprogramovali prezentační web na míru.

Úvodní stránka hned ukazuje, co firma dělá a kde působí, a nabízí dvě hlavní akce: nezávaznou cenovou nabídku a telefonát jedním klikem. Následuje sezónní akce s cenou, pás se značkami, které firma montuje (AUX, Daikin, Mitsubishi Electric, Samsung, LG a další), přehled výhod a služeb, postup ve čtyřech krocích od poptávky po servis a ukázka realizací.

Největší přidanou hodnotou webu jsou dvě interaktivní kalkulačky. První z velikosti místnosti, výšky stropu, počtu osob a orientace oken vypočítá doporučený výkon klimatizace v kW. Druhá odhadne cenu montáže podle modelu, výkonu a délky trasy k venkovní jednotce. Zákazník tak získá představu o ceně ještě před prvním kontaktem a rovnou si objedná obhlídku.

Galerie ukazuje fotografie skutečných montáží vnitřních i venkovních jednotek. Na stránce Kontakt je mapa oblasti, kde firma působí, a poptávkový formulář s výběrem služby, souhlasem se zpracováním osobních údajů a ochranou proti spamu. Na každé podstránce je plovoucí tlačítko pro napsání zprávy. Web má i cookie lištu a stránku GDPR.

Každá podstránka má vlastní titulek a popis zaměřené na lokální vyhledávání (např. „Klimatizácie Michalovce – montáž a servis“). Vizuál s modrou paletou a výraznými žlutými tlačítky působí svěže a „chladivě“. Web je plně responzivní, protože většina zákazníků přichází z mobilu.
TXT,
        ],
        'stavus-interierove-prace' => [
            'title' => 'STAV US — web pro interiérové realizace',
            'summary' => 'Web firmy na dlažby, mikrocement a koupelny, s referencemi, porovnáním před a po a blogem.',
            'description' => <<<'TXT'
STAV US je firma z Trenčína, která se věnuje výhradně interiérovým pracím: velkoformátovým dlažbám, mikrocementu, dekoračním stěrkám a benátskému štuku a kompletním rekonstrukcím koupelen na klíč. U takové práce zákazník vybírá hlavně očima, proto měl web stát na fotografiích skutečných realizací a působit stejně čistě a precizně jako práce, kterou firma odvádí. Pro firmu jsme navrhli a naprogramovali web na míru.

Úvodní stránku otevírá velkoplošný slider se třemi tématy (obklad, řemeslo, koupelny), elegantní patkovou typografií a výzvou k nezávazné konzultaci. Následuje přehled pěti služeb, postup spolupráce od konzultace po předání a interaktivní porovnání před a po. Návštěvník při něm myší nebo prstem posouvá dělicí čáru a na vlastní oči vidí, jak se koupelna změnila.

Stránka Služby podrobně rozepisuje každou službu a obsahuje orientační harmonogram rekonstrukce koupelny v šesti krocích s trváním jednotlivých fází, aby zákazník věděl, co ho čeká. Reference tvoří galerie realizací s filtrem podle typu práce (dlažby, mikrocement, stěrky, koupelny). Každá realizace má lokalitu a vlastní album fotografií.

Web má i blog s odbornými články, například „Mikrocement vs. klasický obklad“ nebo „5 najčastejších chýb pri rekonštrukcii kúpeľne“. Články pomáhají zákazníkům při rozhodování a zlepšují pozice ve vyhledávání. Obsah spravuje klient sám přes vlastní administraci. Kontaktní formulář chrání před spamem Cloudflare Turnstile a nechybí cookie lišta ani stránky GDPR.

Každá podstránka má titulek a popis zaměřené na lokální vyhledávání („Dlažby, mikrocement a dekoračné stierky – Trenčín“). Vizuál kombinuje bílou, sytou modrou z loga a velké fotografie. Web je plně responzivní včetně slideru a porovnání před a po, které funguje i dotykem na mobilu.
TXT,
        ],
        'regen-zilina-masaze' => [
            'title' => 'REGEN Žilina — web s online rezervací',
            'summary' => 'Web masážního studia s rezervačním systémem, interaktivní mapou těla a recenzemi z Googlu.',
            'description' => <<<'TXT'
REGEN Žilina je masážní studio v centru Žiliny. Věnuje se relaxačním a sportovním masážím, pohybové regeneraci, baňkování a kineziotapingu a pracuje na základě zdravotnického vzdělání. Cílem webu bylo odlišit studio od běžných masážních salonů, vysvětlit jeho odborný přístup a hlavně umožnit klientům rezervovat si termín online bez telefonování. Pro studio jsme navrhli a naprogramovali web na míru v Laravelu.

Srdcem webu je vlastní rezervační systém ve čtyřech krocích: výběr služby, výběr termínu, kontaktní údaje a souhrn. Potvrzení přijde klientovi okamžitě e-mailem. Každá služba v ceníku má vlastní tlačítko pro rezervaci, které ji otevře s už vybranou službou.

Stránka „Čo vás trápi?“ je interaktivní průvodce. Návštěvník klikne na místo na postavě (krční páteř, ramena, bederní oblast, kolena a další) a web mu doporučí vhodnou proceduru. Na úvodní stránce animace ve třech fázích (napětí, masáž, uvolnění) názorně ukazuje, co se během masáže děje. Pod ní běží pás recenzí načítaných z Googlu s hodnocením 4,9.

Web má i marketingové prvky: vyskakovací okno se slevou, ve kterém si návštěvník odkryje slevový kód a rovnou s ním rezervuje, a přehledný ceník hlavních a doplňkových služeb. Cookie lišta rozlišuje nezbytné cookies a externí obsah, takže Google Mapy se načtou až po souhlasu. Nechybí obchodní podmínky ani ochrana soukromí.

Vizuál staví na tlumené zelené, elegantní patkové typografii a klidných fotografiích, aby web navozoval stejnou atmosféru jako samotné studio. Každá podstránka má titulek a popis zaměřené na vyhledávání („Masáže v Žiline“) a web je plně responzivní.
TXT,
        ],
        'hotel-hradok' => [
            'title' => 'Hotel Hrádok — web pro pronájem hotelu',
            'summary' => 'Web horského hotelu pro exkluzivní pronájem na svatby, oslavy a firemní akce, s rezervačním formulářem.',
            'description' => <<<'TXT'
Hotel Hrádok leží v obci Bystrička na úpatí Malé Fatry. Nefunguje jako běžný hotel: celý objekt s 12 pokoji a kapacitou 39 lůžek se pronajímá výhradně jedné skupině, například na svatbu, rodinnou oslavu, firemní teambuilding nebo dětský tábor. Web proto musel prodávat soukromí a zážitek, ne jednotlivé pokoje, a jasně vést návštěvníka k poptávce na konkrétní termín. Pro hotel jsme navrhli a naprogramovali web na míru jako rychlou single-page aplikaci.

Úvodní stránku otevírá celoplošná noční fotografie hotelu v horách s výzvou k rezervaci celého objektu. Následuje představení filozofie exkluzivního pronájmu, přehled kapacity (pokoje, lůžka, přistýlky) a čtyři typy akcí: svatby, firemní akce, oslavy a dětské tábory se sportovními soustředěními. Každý typ má vlastní podstránku s detaily.

Sekce Vybavení představuje v kartách s fotografiemi všechny prostory: vinárnu, společenskou místnost, dětský koutek, wellness s vířivkou a saunou, kuchyni, bar, hernu s kulečníkem a šipkami, zahradu s ohništěm, jídelnu a ubytování. Každý prostor má vlastní stránku. Stránka Lokalita popisuje polohu v regionu Turiec a nabízí tipy na výlety v okolí, například Martinské hole, Gaderskou dolinu, skanzen, Turčianske Teplice a hrady.

Hlavním konverzním prvkem je rezervační formulář s typem akce, datem od–do, předpokládaným počtem hostů a doplňujícími informacemi. Kratší kontaktní formulář je i na dalších stránkách, aby návštěvník mohl napsat kdykoliv. Web má stránky GDPR a cookies.

Vizuál spojuje lesní zelenou, elegantní patkové nadpisy a velké fotografie hotelu a přírody, takže působí klidně a prémiově. Navigace mezi stránkami je okamžitá, bez načítání, a web je plně responzivní.
TXT,
        ],
        'makiva-epoxidovy-nabytok' => [
            'title' => 'Makiva — web pro epoxidový nábytek',
            'summary' => 'Luxusní web výrobce epoxidových stolů na míru s katalogem kolekcí a animacemi při scrollování.',
            'description' => <<<'TXT'
Makiva je rodinná dílna, která ručně vyrábí stoly, hodiny a interiérové doplňky z masivního dřeva a epoxidové pryskyřice. Každý kus je originál a prodává se jako umělecké dílo, ne jako běžný nábytek. Web proto musel působit jako luxusní galerie: nechat vyniknout kresbu dřeva a lesk pryskyřice a návštěvníka přesvědčit, aby si objednal vlastní kus na míru. Pro Makivu jsme navrhli a vytvořili web na WordPressu.

Design staví na tmavém pozadí, zlatých akcentech a elegantní patkové typografii, na kterých dřevo a epoxid na fotografiích doslova září. Úvodní stránku otevírá atmosférický záběr stolu v interiéru se sloganem „Umenie, ktoré Vás reprezentuje“. Stránkou provázejí plynulé animace při scrollování (GSAP a ScrollTrigger): texty se odhalují po řádcích, obrázky se jemně posouvají a sekce postupně nabíhají.

Katalog produktů je rozdělený na kolekce stolů, hodin a doplňků a obsahuje téměř dvacet originálních kousků s vlastními jmény, jako Čierna žila, Srdce stromu nebo Olivová perla. Detail produktu má fotogalerii, příběh produktu, technické parametry a dvě jasné výzvy: poptat cenu a dostupnost, nebo navrhnout vlastní produkt.

Úvodní stránka dál vysvětluje postup výroby na míru ve čtyřech krocích (konzultace, výběr dřeva, design pryskyřice, ruční výroba), radí, jak o epoxidový nábytek pečovat, a ukazuje reference zákazníků ve slideru. Stránka O nás vypráví příběh dílny a její přístup k řemeslu.

Klient si produkty i texty spravuje sám přes WordPress. Web je plně responzivní a animace fungují i na mobilu.
TXT,
        ],
        'attelier-kay-fotografka' => [
            'title' => 'Attelier Kay — web fotografky',
            'summary' => 'Minimalistický portfoliový web fotografky s galeriemi podle typu focení a přehledem služeb.',
            'description' => <<<'TXT'
Attelier Kay je značka fotografky Karin, která fotí svatby, portréty, rodiny, těhotenská a ateliérová focení i akce. Její styl stojí na přirozenosti, emocích a černobílé estetice, bez pózování. Web měl být stejně tichý a čistý jako její fotografie: nechat mluvit obrázky a návštěvníka přivést k rezervaci termínu. Pro Karin jsme navrhli a vytvořili web na WordPressu.

Design je záměrně minimalistický: teplé bílé pozadí, velké patkové nadpisy psané verzálkami a spousta volného prostoru. Úvodní stránku otevírá heslo „Okamih, ktorý nezmizne“ a fotografie ze svatby. Následuje osobní představení Karin, výběr nejlepších prací a rozcestník šesti typů focení, každý s krátkým poetickým podtitulem.

Portfolio je rozdělené do galerií podle typu focení. Například svatební galerie ukazuje jednotlivé páry v samostatných sliderových sadách a fotografie se otevírají na celou obrazovku v lightboxu. Stránka Služby popisuje u každého typu focení průběh zážitku a obsah balíčku a odkazuje na ceník v PDF ke stažení.

Celým webem se táhnou výzvy k rezervaci termínu a odkazy na Instagram a Facebook, kde Karin zveřejňuje aktuální tvorbu. Obsah i galerie si spravuje sama přes WordPress. Web je plně responzivní, takže fotografie vypadají dobře i na mobilu, odkud si je prohlíží většina lidí.
TXT,
        ],
        'tehotenska-fotografia' => [
            'title' => 'Těhotenská fotografie',
            'summary' => 'Těhotenské focení v přírodě při západu slunce i v ateliéru, s partnerem i se starší dcerkou.',
            'client' => 'Soukromí klienti',
            'description' => <<<'TXT'
Těhotenské focení je o očekávání a tichu. Toto období zachytáváme jemně, bez inscenace. Nejdřív si popovídáme o pocitu a náladě a společně vybereme místo, exteriér nebo ateliér.

Ve výběru jsou siluety budoucích rodičů proti zapadajícímu slunci na louce, hravý koncept s novinami „Breaking news – still pregnant“, čisté ateliérové portréty i něžné záběry maminky se starší dcerkou. Fotky procházejí autorskou postprodukcí a předávají se v online galerii.

Fotografie vznikly ve spolupráci s fotografkou Karin (Attelier Kay), se kterou Clicki spolupracuje na fotografiích pro weby a sociální sítě klientů.
TXT,
        ],
        'eventova-fotografia' => [
            'title' => 'Eventová fotografie',
            'summary' => 'Dynamické záběry z akcí bojových sportů: nástupy v kouři, akce v kleci i vítězné momenty.',
            'client' => 'Organizátoři akcí',
            'description' => <<<'TXT'
Eventové focení je o vnímání prostoru a dění. Zachytáváme to, co vytváří atmosféru akce, detaily i celek, a fotíme diskrétně, abychom nenarušovali její průběh.

Výběr je z galavečerů bojových sportů (MMA a kickbox): nástupy zápasníků v kouři a světlech, rychlá akce v ringu a v kleci i emotivní vítězné momenty. Při náročném světle a rychlém pohybu se ukáže zkušenost fotografa. Fotky organizátoři využijí k propagaci dalších ročníků, pro partnery i na sociální sítě.

Fotografie vznikly ve spolupráci s fotografkou Karin (Attelier Kay), se kterou Clicki spolupracuje na fotografiích pro weby a sociální sítě klientů.
TXT,
        ],
        'rodinna-fotografia' => [
            'title' => 'Rodinná fotografie',
            'summary' => 'Uvolněné rodinné focení v ateliéru plné smíchu, objetí a skutečných emocí.',
            'client' => 'Soukromí klienti',
            'description' => <<<'TXT'
Rodinné focení je o propojení. Nepózujeme a nikoho do ničeho nenutíme. Stačí krátké naladění před focením a potom už jen zachytáváme dynamiku rodiny: smích, objetí, dovádění i tiché pohledy.

Výběr je z ateliérového focení tříčlenné rodiny. Kombinuje společné záběry, portréty jednotlivých členů a hravé momenty v černobílém i barevném provedení. Rodina dostane upravené fotografie v soukromé online galerii.

Fotografie vznikly ve spolupráci s fotografkou Karin (Attelier Kay), se kterou Clicki spolupracuje na fotografiích pro weby a sociální sítě klientů.
TXT,
        ],
        'atelierova-fotografia' => [
            'title' => 'Ateliérová fotografie',
            'summary' => 'Minimalistické ateliérové focení: čisté pozadí, práce se světlem a pohybem, jednotlivci i páry.',
            'client' => 'Soukromí klienti',
            'description' => <<<'TXT'
Ateliérové focení je návratem k podstatě. Čisté linie, měkké světlo a emoce bez rušivých vlivů. Před focením si společně ujasníme koncept a minimalistický styling a samotné focení probíhá v klidu, bez spěchu.

Ve výběru jsou portréty jednotlivců i párů na bílém a šedém pozadí, záběry s pohybem a jeden výraznější koncept s červenou drapérií. Ateliér je ideální i pro profilové a firemní fotky na web, kde potřebujete jednotný a čistý vzhled.

Fotografie vznikly ve spolupráci s fotografkou Karin (Attelier Kay), se kterou Clicki spolupracuje na fotografiích pro weby a sociální sítě klientů.
TXT,
        ],
        'portretna-fotografia' => [
            'title' => 'Portrétní fotografie',
            'summary' => 'Portréty v exteriéru i interiéru: u moře, v lese, v lomu i ve městě, bez strojených póz.',
            'client' => 'Soukromí klienti',
            'description' => <<<'TXT'
Portréty nejsou o pózách, ale o přítomnosti. Při focení vytváříme bezpečný prostor, ve kterém může být člověk sám sebou, a jemně ho vedeme, aby výsledek působil přirozeně.

Výběr zahrnuje portréty na různých místech: na skalnatém pobřeží, v lese při západu slunce, v zatopeném lomu i v městském prostředí. Černobílé i barevné záběry procházejí uměleckou postprodukcí. Hodí se jako osobní památka, na sociální sítě i na firemní web.

Fotografie vznikly ve spolupráci s fotografkou Karin (Attelier Kay), se kterou Clicki spolupracuje na fotografiích pro weby a sociální sítě klientů.
TXT,
        ],
        'svadobna-fotografia' => [
            'title' => 'Svatební fotografie',
            'summary' => 'Dokumentární a umělecké záběry ze svateb: přípravy, obřad, první tanec i tiché momenty mezi nimi.',
            'client' => 'Soukromí klienti',
            'description' => <<<'TXT'
Svatbu fotíme jako tiší pozorovatelé. Nezasahujeme do dění a zachytáváme emoce, pohledy a momenty, které se dějí přirozeně: od ranních příprav a upravování motýlka přes obřad v kostele až po první tanec v kouři a večerní zábavu.

Výběr ukazuje záběry z několika svateb. Převažuje nadčasová černobílá estetika, kterou doplňují barevné portréty páru v podzimní přírodě. Každou svatbu předáváme s citlivou autorskou postprodukcí.

Fotografie vznikly ve spolupráci s fotografkou Karin (Attelier Kay), se kterou Clicki spolupracuje na fotografiích pro weby a sociální sítě klientů.
TXT,
        ],
    ],

    'posts' => [
        'kolko-stoji-web-na-mieru' => [
            'title' => 'Kolik stojí web na míru a na čem závisí jeho cena',
            'summary' => 'Proč se nabídky na web liší i o stovky eur a na co si dát pozor, abyste neplatili za zbytečnosti.',
            'body' => <<<'TXT'
Otázka „kolik stojí web“ je jako otázka „kolik stojí auto“. Dá se koupit levné i luxusní a obě vás odvezou do práce. Rozdíl je v tom, co od něj očekáváte a jak dlouho vám má sloužit.

> Základní pravidlo: nízká cena bez rozpisu je skoro vždy jen odložený doplatek. Ptejte se, co přesně obsahuje.

## Co cenu webu ovlivňuje nejvíc

Cena není dílem náhody. Skládá se z několika věcí, které si můžete před oslovením dodavatele promyslet:

- **Rozsah:** jedna stránka (landing page) je úplně jiná práce než firemní web s desítkou podstránek nebo e-shop.
- **Design:** šablona s upravenými barvami je levnější, ale vypadá jako stovky jiných webů. Design na míru stojí víc, ale odliší vás.
- **Funkce:** rezervace, platební brána, klientská zóna nebo propojení na účetní systém přidávají vývojářské hodiny.
- **Obsah:** texty, fotografie a grafika. Pokud je máte připravené, ušetříte. Pokud ne, připraví se za příplatek.
- **Rychlost a SEO:** web, který se načte za vteřinu a je správně nastavený pro Google, dá víc práce než „jen hezká stránka“.

## Proč jsou nabídky tak rozdílné

Dvě nabídky na „firemní web“ můžou vypadat stejně, ale skrývat dvě úplně odlišné věci. Jedna zahrnuje design, programování, SEO základ i zaškolení. Druhá jen nasazení hotové šablony. Proto si vždy žádejte rozpis toho, co cena obsahuje.

[[projekt:hotel-hradok]]

## Na co si dát pozor

- **Nízká cena bez rozpisu.** Často znamená, že se něco doplatí později.
- **Chybějící správa obsahu.** Pokud si nedokážete změnit text sami, platíte za každou drobnost.
- **Žádná dokumentace a zaškolení.** Web má být váš, ne závislý na jednom člověku.
- **Zapomenutá údržba.** Weby je potřeba aktualizovat a zálohovat. Počítejte s tím od začátku.

## Jak rozumně ušetřit

Nezačínejte tím, že budete škrtat kvalitu. Začněte tím, že si ujasníte cíl: jestli má web prodávat, získávat poptávky, nebo jen informovat. Čím přesnější zadání, tím přesnější a často i nižší cena. Pomůže také rozdělit projekt na etapy, kdy nejdřív spustíte to nejdůležitější a ostatní přidáte později.

Pokud chcete orientační odhad pro svůj případ, v našem konfigurátoru nabídky si ho za minutu a nezávazně naklikáte.
TXT,
        ],
        'co-je-seo-a-preco-ho-potrebujete' => [
            'title' => 'Co je SEO a proč ho váš web potřebuje',
            'summary' => 'Jednoduché vysvětlení, jak funguje vyhledávání na Googlu a co můžete udělat, aby vás lidé našli.',
            'body' => <<<'TXT'
Představte si, že máte krásný obchod, ale v neoznačené uličce, kudy nikdo nechodí. Přesně tak vypadá web bez SEO. Existuje, ale nikdo ho nenajde.

SEO (optimalizace pro vyhledávače) je soubor úprav, díky kterým vás Google lépe pochopí a ukáže lidem, kteří hledají právě to, co nabízíte.

## Z čeho se SEO skládá

- **Technická stránka:** rychlé načítání, fungování na mobilu, bezpečné spojení (HTTPS) a čistá struktura webu.
- **Obsah:** texty, které odpovídají na otázky lidí. Ne reklamní fráze, ale konkrétní informace.
- **Důvěryhodnost:** odkazy z jiných kvalitních stránek, recenze a profil firmy na Googlu.
- **Lokální SEO:** pokud působíte v konkrétním městě, je potřeba se ukázat v mapách a ve výsledcích „v okolí“.

[[projekt:regen-zilina-masaze]]

## Proč je to důležité

Většina lidí klikne na jeden z prvních výsledků. Pokud jste na druhé stránce, pro zákazníka v podstatě neexistujete. Na rozdíl od reklamy se za SEO neplatí za každé kliknutí, a když se jednou podaří dostat výš, výsledky vydrží dlouho.

## Co můžete udělat hned

- Zkontrolujte, jestli se váš web na mobilu zobrazuje bez problémů.
- Každá podstránka by měla mít vlastní jedinečný nadpis a krátký popis.
- Přidejte svou firmu do Google Business profilu a vyplňte ho celý.
- Pište o tom, co vaši zákazníci skutečně řeší, například formou blogu.

> Jedna věc platí vždy: nejlepší SEO je web, který je rychlý, přehledný a odpovídá na to, co lidé skutečně hledají.

## Co SEO není

SEO není kouzlo a nedá se udělat za týden. Výsledky přicházejí v řádu týdnů až měsíců. Pozor také na ty, kdo slibují „1. místo na Googlu zaručeně“. Nikdo kromě Googlu to zaručit nemůže.

Pokud si nejste jistí, jak na tom váš web je, rádi se na něj podíváme a poradíme, co má smysl opravit jako první.
TXT,
        ],
        'sedem-chyb-kvoli-ktorym-web-nepredava' => [
            'title' => '7 chyb, kvůli kterým váš web neprodává',
            'summary' => 'Web může vypadat hezky, a přesto nezískávat poptávky. Toto jsou nejčastější důvody, proč se to stává.',
            'body' => <<<'TXT'
Hezký web ještě není dobrý web. Pokud vám nepřivádí zákazníky, někde se ztrácí pozornost. Tady jsou chyby, které vídáme nejčastěji.

> Rychlý test: ukažte svůj web někomu cizímu na pět vteřin. Pokud nedokáže říct, co nabízíte, máte práci.

## 1. Není jasné, co děláte

Návštěvník má na rozhodnutí pár vteřin. Pokud z první obrazovky nepochopí, co nabízíte a pro koho, odejde. Hlavní nadpis má odpovídat na otázku: „Co z toho mám já?“

## 2. Chybí jasná výzva k akci

Po přečtení stránky by měl zákazník vědět, co udělat dál. Zavolat, napsat, objednat. Pokud tlačítko chybí nebo se ztrácí, klikat nebude.

## 3. Web je pomalý

Pokud se stránka načítá déle než tři vteřiny, velká část lidí odejde ještě před jejím zobrazením. Nejčastějšími viníky jsou obrovské obrázky a zbytečné doplňky.

## 4. Nefunguje dobře na mobilu

Většina návštěv dnes přichází z telefonu. Malé písmo, přeplněné menu nebo tlačítka, na která se nedá trefit, znamenají ztracené poptávky.

[[projekt:orvex-mt-eshop]]

## 5. Žádná důvěra

Bez referencí, recenzí, fotek skutečných lidí nebo ukázek práce nemá návštěvník důvod věřit, že jste dobří. Důvěra je často důležitější než cena.

## 6. Dlouhý a složitý kontaktní formulář

Každé zbytečné pole snižuje počet odeslaných zpráv. Ptejte se jen na to, co pro první kontakt opravdu potřebujete vědět.

## 7. Web se nikdy neaktualizuje

Starý obsah, neplatné ceny a rozbité odkazy působí nedůvěryhodně. Web není brožura, je to živá vizitka firmy.

## Kde začít

Otevřete si vlastní web na telefonu a zkuste splnit úkol svého zákazníka: najít cenu nebo vás kontaktovat. Pokud narazíte na překážku, našli jste první místo, kde se dá něco zlepšit.
TXT,
        ],
        'ako-zrychlit-web' => [
            'title' => 'Jak zrychlit web: praktický průvodce bez zbytečného žargonu',
            'summary' => 'Rychlý web prodává víc a Google ho má raději. Tady je, co ovlivňuje rychlost a kde začít.',
            'body' => <<<'TXT'
Rychlost webu není technická drobnost. Ovlivňuje, jestli návštěvníci zůstanou, jestli vás Google ukáže výš a jestli vám zákazník nakonec napíše.

## Jak zjistit, jak na tom jste

Zadejte adresu svého webu do bezplatného nástroje Google PageSpeed Insights. Dostanete skóre pro mobil i počítač a seznam konkrétních doporučení. Zaměřte se na mobil, tam bývají výsledky horší.

> Zlaté pravidlo: pokud se web na mobilu ukáže do tří vteřin, většina lidí zůstane. Co je navíc, je bonus.

## Nejčastější příčiny pomalého webu

- **Velké obrázky:** fotka z mobilu může mít 5 MB, ale na webu stačí zlomek.
- **Zbytečné pluginy a skripty:** každé doplňkové rozšíření něco načítá.
- **Slabý hosting:** pokud je server pomalý, žádná optimalizace ho nezachrání.
- **Chybějící cache:** web se při každé návštěvě skládá znovu, přestože by mohl být připravený.
- **Těžká písma a videa:** nahrávejte jen to, co opravdu používáte.

## Co opravit jako první

1. **Obrázky.** Zmenšete je na reálnou velikost a použijte moderní formáty (WebP). Bývá to největší skok v rychlosti.
2. **Líné načítání.** Obrázky pod okrajem první obrazovky se můžou načíst až při scrollování.
3. **Odstraňte nepoužívané doplňky** a skripty třetích stran, které nepotřebujete.
4. **Zapněte cache** a kompresi na serveru.
5. **Zkontrolujte hosting.** Levný sdílený hosting může být brzdou.

[[projekt:cool-comfort-klimatizacie]]

## Kolik je dost

Cílem není dokonalé skóre 100, ale web, který na mobilu působí jako hotový za dvě až tři vteřiny. Rozdíl mezi pěti a dvěma vteřinami zákazníci cítí, rozdíl mezi 90 a 100 body už téměř vůbec.

Pokud si nechcete zatěžovat hlavu technikou, zrychlení webu uděláme za vás včetně měření před úpravou a po ní.
TXT,
        ],
        'preco-je-sprava-webu-lacnejsia-ako-oprava' => [
            'title' => 'Proč je pravidelná správa webu levnější než oprava po havárii',
            'summary' => 'Web není hotový, když se spustí. Bez údržby je jen otázkou času, kdy se rozbije v tu nejhorší chvíli.',
            'body' => <<<'TXT'
Mnoho firem si web objedná, zaplatí a zapomene na něj. Dokud funguje, je všechno v pořádku. Problém přichází, když přestane.

## Co se s webem děje na pozadí

Technologie se mění. Prohlížeče, verze PHP, bezpečnostní záplaty, pluginy i systém, na kterém web běží, dostávají aktualizace. Pokud se neaplikují, vznikají mezery, kterými se dá do webu dostat.

> Web je jako auto: pravidelný servis stojí zlomek toho, co oprava po poruše uprostřed cesty.

## Nejčastější havárie

- **Napadený web:** nasazený spam, přesměrování na cizí stránky nebo zablokování Googlem.
- **Neaktuální plugin:** po aktualizaci serveru web najednou přestane fungovat.
- **Vypršelý certifikát:** prohlížeč začne návštěvníky strašit varováním před nebezpečným spojením.
- **Ztráta dat:** bez zálohy se rozbitý web nedá vrátit zpět.

## Co obnáší rozumná správa

- Pravidelné aktualizace systému a doplňků.
- Automatické zálohy a ověření, že se dají obnovit.
- Monitoring dostupnosti: o výpadku se dozvíte dřív než zákazník.
- Bezpečnostní kontrola a ochrana před spamem.
- Drobné úpravy obsahu, ceny nebo fotky bez nutnosti shánět vývojáře.

[[projekt:hotel-hradok]]

## Proč se to vyplatí

Oprava po havárii je vždy dražší, protože se děje pod tlakem. Platíte za urgentní zásah, přicházíte o zákazníky a někdy i o dobré jméno. Měsíční paušál je předvídatelný náklad a klid v hlavě.

Pokud chcete mít o web postaráno, nabízíme správu webu s pevným měsíčním poplatkem a jedním kontaktem na všechno.
TXT,
        ],
        'socialne-siete-pre-malu-firmu' => [
            'title' => 'Sociální sítě pro malou firmu: jak začít, aby to nebyla ztráta času',
            'summary' => 'Nemusíte být všude. Stačí si vybrat správnou síť, mít plán a držet se ho.',
            'body' => <<<'TXT'
U slova „sociální sítě“ si mnoho majitelů firem představí nekonečné publikování a tlak, že musí být všude. Ve skutečnosti stačí méně, ale cíleně.

## Vyberte si jednu až dvě sítě

Každá síť má jiné publikum. Než začnete, promyslete si, kde se vaši zákazníci pohybují:

- **Instagram:** vizuální témata jako jídlo, móda, krása, interiér, fotografie a služby s výsledkem, který se dá ukázat.
- **Facebook:** lokální firmy, komunity, události a starší cílová skupina.
- **LinkedIn:** B2B služby, nábor a odborná komunikace.

![Silný obraz zastaví palec při scrollování. Kvalitní obsah je polovina úspěchu.](/uploads/blog/social-fig.jpg)

## Ujasněte si, proč tam jste

Chcete získávat poptávky, budovat značku, nebo komunikovat se stávajícími zákazníky? Na cíli závisí obsah i to, jak budete výsledek měřit.

## Jednoduchý obsahový plán

Vyhněte se čistě reklamním příspěvkům. Osvědčený poměr je takový:

1. **Užitečný obsah:** tipy, návody, odpovědi na časté otázky.
2. **Zákulisí:** jak pracujete, kdo jste, co se u vás děje.
3. **Důkaz:** hotové projekty, recenze, výsledky klientů.
4. **Nabídka:** jasná výzva, co má zákazník udělat.

## Pravidelnost poráží intenzitu

Lepší je přidávat dva kvalitní příspěvky týdně celé měsíce než deset za týden a pak se odmlčet. Připravte si plán na měsíc dopředu a obsah můžete dávkovat.

> Číslo, které se neodrazí v poptávkách nebo prodeji, je jen ozdoba. Měřte to, co pro vás skutečně znamená růst.

## Co měřit

Nesledujte jen počet lajků. Důležitější jsou dosah, uložené příspěvky, zprávy od lidí a to, kolik poptávek skutečně přišlo.

Pokud sociální sítě nechcete řešit sami, můžeme se o ně starat: od plánu přes grafiku a fotky až po publikování.
TXT,
        ],
        'co-ma-obsahovat-dobra-vizualna-identita' => [
            'title' => 'Co má obsahovat dobrá vizuální identita a proč nestačí jen logo',
            'summary' => 'Logo je jen začátek. Značka působí důvěryhodně, když vypadá stejně všude, kde ji zákazník potká.',
            'body' => <<<'TXT'
Logo je to, co si lidé zapamatují jako první, ale samo o sobě z vás značku neudělá. Značka vzniká z celku: jak vypadáte na webu, vizitce, faktuře i v příspěvku na Instagramu.

## Z čeho se vizuální identita skládá

- **Logo a jeho varianty:** barevné, černobílé, horizontální, čtvercové pro profilovku.
- **Barevná paleta:** hlavní a doplňkové barvy s přesnými kódy.
- **Typografie:** pár vybraných písem pro nadpisy a texty.
- **Grafické prvky:** ikony, vzory, styl fotografií a ilustrací.
- **Pravidla použití:** jak logo používat, co se nesmí, jaké jsou ochranné zóny.

[[projekt:stavus-interierove-prace]]

## Proč na konzistentnosti záleží

Když vás zákazník potká na webu, na letáku a na sociálních sítích a vždy vypadáte stejně, vytvoří se pocit profesionality. Chaos ve vizuálu naopak působí, jako byste neměli věci pod kontrolou.

## Nejčastější chyby

- Logo, které se dá použít jen na bílém pozadí.
- Příliš mnoho barev a písem bez systému.
- Design podle módy, který za pár let zestárne.
- Žádná pravidla, takže si každý vytváří vlastní verzi.

> Dobrou značku poznáte podle toho, že ji poznáte i bez loga: barvy, tón i styl fotografií mluví za ni.

## Jak na to rozumně

Začněte otázkou, jaká má značka být a pro koho. Teprve potom se řeší barvy a tvary. Dobrá identita je jednoduchá, čitelná v malé velikosti a funguje i bez barev.

Rádi připravíme logo i kompletní manuál značky tak, abyste ho uměli používat sami.
TXT,
        ],
        'ako-sa-pripravit-na-firemne-fotenie' => [
            'title' => 'Jak se připravit na firemní focení, aby se z něj dalo opravdu čerpat',
            'summary' => 'Dobré fotky nejsou jen otázkou fotografa. Pomůže vám příprava, seznam záběrů a pár jednoduchých pravidel.',
            'body' => <<<'TXT'
Fotky z firemního focení využijete na webu, v nabídce, na sociálních sítích i v tištěné podobě. Proto se vyplatí se na ně dobře připravit, abyste si z jednoho dne odnesli materiál na celý rok.

## Před focením

- **Ujasněte si účel:** web, sociální sítě, nábor, nebo katalog? Podle toho se liší záběry.
- **Udělejte si seznam záběrů:** lidé, prostory, pracovní postup, produkty, detaily. Nemusí být dokonalý, stačí osnova.
- **Domluvte si termín:** vyberte čas, kdy je v provozu dobré světlo a není velký ruch.
- **Ukliďte prostory:** zbytečné věci, kabely a papíry na stole se na fotkách rozhodně ukážou.

![Klidná atmosféra a pár slov před focením dokážou zázraky. Přirozené záběry vznikají, když se lidé cítí dobře.](/uploads/blog/photo-fig.jpg)

## Oblečení a lidé

Zvolte jednoduché oblečení bez výrazných vzorů a velkých log. Barvy mají ladit s vaší značkou. Lidem, kteří nejsou zvyklí stát před objektivem, pomáhá, když jim předem řeknete, co se bude dít. Menší tréma znamená přirozenější fotky.

## Během focení

Nebojte se vyzkoušet i záběry v pohybu, například při práci s klientem. Působí živěji než naaranžované pózy. Ptejte se fotografa na cokoliv, co vás napadne, obvykle má dobrý odhad, jak věci ukázat.

[[projekt:portretna-fotografia]]

## Po focení

Domluvte se na formátech a velikostech, které budete potřebovat. Je dobré mít verzi na web, na sociální sítě i na tisk. Fotky si seřaďte do složek a pojmenujte je, ušetříte si hledání o rok později.

Pokud plánujete focení pro firmu, produkty nebo tým, rádi s vámi projdeme cíl i seznam záběrů.
TXT,
        ],
        'kolko-stoji-svadobny-fotograf' => [
            'title' => 'Kolik stojí svatební fotograf a na čem závisí cena',
            'summary' => 'Proč se ceny svatebních fotografů liší a jak zjistit, co za peníze opravdu dostanete, abyste nepřeplatili ani nešetřili na nesprávném místě.',
            'body' => <<<'TXT'
Svatební fotografie jsou jednou z mála věcí, které vám po svatbě zůstanou. Proto otázka „kolik stojí svatební fotograf“ není jen o čísle, ale o tom, co za ty peníze dostanete.

## Na čem závisí cena svatebního fotografa

Cena není náhodná. Ovlivňuje ji několik věcí:

- **Délka focení:** od příprav až po první tanec, nebo jen obřad a skupinové fotky.
- **Počet fotografů:** jeden fotograf, nebo tým včetně druhého fotografa či videa.
- **Místo a cestování:** svatba v jiném městě nebo v zahraničí znamená i cestovní náklady.
- **Zpracování:** kolik záběrů dostanete, jak dlouho se zpracovávají a jak jsou upravené.
- **Doplňky:** tištěné fotoalbum, fotokniha, USB se soubory nebo online galerie.
- **Zkušenosti a styl:** portfolio, které vám sedne, a dostupnost v oblíbených termínech.

## Na čem raději nešetřit

Svatební den se nedá zopakovat. Pokud fotograf selže, záběry se nedají nafotit znovu. Šetřete spíš na doplňcích (vyšší počet fotek do alba, tištěné produkty) než na zkušeném fotografovi a přiměřeném čase na focení.

## Co si ověřit před rezervací

1. Prohlédněte si **kompletní svatby**, ne jen nejlepší záběry z portfolia.
2. Zeptejte se, **kolik záběrů** dostanete a v jakém termínu.
3. Zjistěte, co se stane, když fotograf onemocní (náhradník).
4. Domluvte si **smlouvu** s datem, rozsahem a cenou.
5. Ověřte si, jestli cena zahrnuje **cestovné** a případné příplatky.

## Jak s námi vyřešit cenu

Cenu svatební fotografie připravujeme podle rozsahu: délky focení, místa a toho, co potřebujete. Napište nám datum a místo svatby a dostanete nezávaznou nabídku s jasným rozpisem.
TXT,
        ],
        'ako-vybrat-svadobneho-fotografa' => [
            'title' => 'Jak vybrat svatebního fotografa: 7 tipů',
            'summary' => 'Výběr svatebního fotografa je jedno z nejdůležitějších rozhodnutí při plánování svatby. Tady je 7 tipů, jak se v nabídkách neztratit a vybrat toho pravého.',
            'body' => <<<'TXT'
Svatební fotograf je s vámi od rána do večera a zachytává nejdůležitější momenty. Proto se vyplatí vybrat ho s rozvahou, nejen podle ceny.

## 1. Podívejte se na styl, který vás oslovuje

Někdo fotí dokumentárně a nenápadně, jiný víc režíruje a nechává pózovat. Projděte si portfolio a vyberte takového fotografa, jehož záběry byste chtěli mít ze své vlastní svatby.

## 2. Prohlédněte si celé svatby, nejen výběr

Nejlepších 10 fotek vypadá skvěle u každého. Požádejte o kompletní galerii z jedné svatby, abyste viděli, jak vypadá celý den.

## 3. Sejděte se, nebo si zavolejte

Fotograf bude celý den mezi vámi a hosty. Je důležité, abyste si sedli a cítili se s ním dobře. Při hovoru hned poznáte, jestli si rozumíte.

## 4. Zeptejte se na průběh dne

Dobrý fotograf vám pomůže s časovým plánem, poradí, kdy je nejlepší světlo, a ví, jak se chovat při obřadu. Zkušený fotograf se ptá, nejen odpovídá.

## 5. Domluvte si, co přesně dostanete

Počet zpracovaných fotek, termín předání, formu (online galerie, USB) a práva k použití. Všechno by mělo být ve smlouvě.

## 6. Myslete na náhradní řešení

Co se stane, když fotograf onemocní? Profesionál má náhradníka nebo záložní řešení a techniku s rezervou.

## 7. Rezervujte si ho včas

Oblíbení fotografové bývají obsazení rok dopředu, hlavně o letních sobotách. Pokud už máte termín svatby, ozvěte se co nejdříve.

## Co dál

Pokud si chcete prohlédnout ukázky naší práce nebo se poradit, napište nám nebo si rezervujte krátký hovor. Rádi vám povíme, jak by vaše svatba vypadala.
TXT,
        ],
        'wordpress-alebo-web-na-mieru' => [
            'title' => 'WordPress, nebo web na míru: co si vybrat pro svou firmu',
            'summary' => 'WordPress je populární a levný na start, web na míru je rychlejší a jedinečný. Porovnali jsme, kdy se vyplatí které řešení.',
            'body' => <<<'TXT'
Při plánování webových stránek se často rozhodujete mezi hotovým systémem, jako je WordPress, a webem na míru. Obě řešení mají smysl, ale pro každého něco jiného.

## WordPress: výhody a nevýhody

**Výhody:** rychlé spuštění, spousta hotových šablon a doplňků, mnoho lidí, kteří s ním umí pracovat.

**Nevýhody:** web bývá kvůli množství pluginů pomalejší, vyžaduje pravidelné aktualizace, je častějším cílem útoků a design z hotové šablony se podobá jiným webům.

## Web na míru: výhody a nevýhody

**Výhody:** vlastní design, rychlost, čistý kód bez balastu, funkce přesně podle vás a vyšší bezpečnost.

**Nevýhody:** vyšší počáteční investice a delší čas přípravy.

## Kdy se vyplatí WordPress

- Potřebujete jednoduchý web rychle a s omezeným rozpočtem.
- Nepotřebujete speciální funkce.
- Obsah budete často měnit sami a máte někoho, kdo web udržuje.

## Kdy se vyplatí web na míru

- Chcete se odlišit od konkurence.
- Potřebujete vlastní funkci (rezervace, kalkulačka, klientská zóna).
- Záleží vám na rychlosti a SEO.
- Plánujete web dlouhodobě rozvíjet.

## Naše doporučení

Pokud je pro vás web hlavním nástrojem pro získávání zákazníků, vyplatí se investovat do řešení na míru: je rychlejší, bezpečnější a lépe se rozvíjí. Pokud chcete jen základní vizitku, WordPress může stačit. Poradíme vám, co je ve vaší situaci rozumné.
TXT,
        ],
        'kedy-potrebujete-redizajn-webu' => [
            'title' => 'Kdy potřebujete redesign webu: 6 signálů',
            'summary' => 'Starý web může zákazníky odhánět. Tady je 6 jasných signálů, že je čas na redesign, a jak ho udělat bez ztráty pozic na Googlu.',
            'body' => <<<'TXT'
Web, který fungoval před několika lety, dnes může působit zastarale a ztrácet zákazníky. Pokud poznáváte některý z těchto signálů, redesign webu se vyplatí.

## 1. Vypadá zastarale

Design z minulé dekády působí nedůvěryhodně. Pokud web neodpovídá tomu, jak vypadáte dnes, zákazník o vás získá špatný dojem ještě před prvním kontaktem.

## 2. Špatně funguje na mobilu

Většina návštěv dnes přichází z telefonu. Pokud se musí přibližovat, písmo je malé nebo se nedá trefit na tlačítka, přicházíte o poptávky i o pozice na Googlu.

## 3. Je pomalý

Pokud se web načítá několik vteřin, návštěvníci odcházejí. Pomalost často způsobují staré technologie a těžké obrázky.

## 4. Nepřináší poptávky

Návštěvnost je, ale nikdo nepíše ani nevolá? Problém bývá ve struktuře, nejasné nabídce nebo chybějící výzvě k akci.

## 5. Těžko se upravuje

Pokud každá změna textu nebo ceny vyžaduje programátora, web vás brzdí. Moderní administrace vám umožní dělat změny sami.

## 6. Změnila se vaše firma

Nové služby, nové zaměření nebo nový branding. Web by to měl odrážet.

## Jak udělat redesign bez ztráty pozic

Při redesignu je důležité zachovat to, co funguje: adresy stránek nebo jejich přesměrování, kvalitní obsah a SEO nastavení. Dobře vedený redesign pozice obvykle nesníží, naopak je díky rychlosti a lepší struktuře zlepší.

Pokud si nejste jistí, jestli váš web potřebuje redesign, nebo jen úpravy, rádi se na něj podíváme a poradíme.
TXT,
        ],
    ],
];
