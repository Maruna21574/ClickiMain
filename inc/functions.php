<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/antispam.php';
require_once __DIR__ . '/booking.php';
require_once __DIR__ . '/mailer.php';
require_once __DIR__ . '/emails.php';

if (PHP_SAPI !== 'cli' && !str_contains($_SERVER['SCRIPT_NAME'] ?? '', '/admin/')) {
    // staré adresy /sluzby?lang=en → /en/sluzby (trvalé presmerovanie, jedna adresa pre jeden obsah)
    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'GET' && isset($_GET['lang']) && is_string($_GET['lang'])) {
        $qs = $_GET;
        unset($qs['lang']);
        $to = in_array($_GET['lang'], ['cs', 'en'], true) ? '/' . $_GET['lang'] : '';
        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $path = preg_replace('#^/(cs|en)(?=/|$)#', '', $path) ?: '/';
        header('Location: ' . $to . $path . ($qs ? '?' . http_build_query($qs) : ''), true, 301);
        exit;
    }
    ob_start(static fn(string $html): string => isset($_SERVER['REQUEST_URI']) && preg_match('#^/(cs|en)(?=[/?]|$)#', $_SERVER['REQUEST_URI']) && str_contains(substr($html, 0, 200), '<!DOCTYPE') ? localize_links($html) : $html);
}

/* ---------- output / escaping ---------- */

function h(?string $s): string
{
    return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8');
}

/** URL statického súboru s verziou podľa času zmeny (obchádza dlhú cache prehliadača po deployi). */
function asset(string $path): string
{
    $file = SITE_ROOT . $path;
    return $path . '?v=' . (is_file($file) ? filemtime($file) : 0);
}

/** Ako h(), ale slovo "Clicki" v texte nahradí inline logom (len pre viditeľný text, nie pre title/meta/alt). */
function brand(?string $s): string
{
    $logo = '<img src="/assets/img/clicki_logo_white.png" alt="Clicki" class="brand-inline">';
    return preg_replace('/\bClicki\b/u', $logo, h($s));
}

/* ---------- language ---------- */

/** Jazykové verzie webu v poradí, v akom sa ukazujú v prepínači. */
const LANGS = [
    'sk' => ['label' => 'SK', 'name' => 'Slovenčina', 'locale' => 'sk_SK', 'switch' => 'Prepnúť do slovenčiny'],
    'cs' => ['label' => 'CZ', 'name' => 'Čeština', 'locale' => 'cs_CZ', 'switch' => 'Přepnout do češtiny'],
    'en' => ['label' => 'EN', 'name' => 'English', 'locale' => 'en_US', 'switch' => 'Switch to English'],
];

function current_lang(): string
{
    static $lang = null;
    if ($lang === null) {
        if (preg_match('#^/(cs|en)(?=[/?]|$)#', $_SERVER['REQUEST_URI'] ?? '', $m)) {
            $lang = $m[1];
        } else {
            $q = $_GET['lang'] ?? '';
            $lang = is_string($q) && isset(LANGS[$q]) ? $q : 'sk';
        }
    }
    return $lang;
}

/** Cesta aktuálnej stránky bez jazykovej predpony a bez query. */
function request_path(): string
{
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $path = preg_replace(['#^/(cs|en)(?=/|$)#', '#/index\.php$#'], ['', '/'], $path);
    return $path === '' ? '/' : $path;
}

/** Cesta v danom jazyku: lang_path('/sluzby', 'en') → /en/sluzby. */
function lang_path(string $path, ?string $lang = null): string
{
    $lang = $lang ?? current_lang();
    if ($lang === 'sk' || !str_starts_with($path, '/') || preg_match('#^/(cs|en)(?=[/?\#]|$)#', $path)) {
        return $path;
    }
    return '/' . $lang . ($path === '/' ? '/' : $path);
}

/** V českej a anglickej verzii doplní predponu do všetkých interných odkazov a formulárov. */
function localize_links(string $html): string
{
    $lang = current_lang();
    return preg_replace('#\b(href|action)="/(?!/|assets/|uploads/|admin|favicon|robots\.txt|sitemap\.xml|cs/|en/)#', '$1="/' . $lang . '/', $html);
}

function load_i18n(): array
{
    static $dict = null;
    if ($dict === null) {
        $file = __DIR__ . '/i18n/' . current_lang() . '.php';
        $dict = file_exists($file) ? require $file : [];
    }
    return $dict;
}

function t(string $key): string
{
    $dict = load_i18n();
    $val = $dict[$key] ?? $key;
    return is_string($val) ? $val : $key;
}

/** Ako t(), ale pre štruktúrovaný obsah (polia — services, faq, values...). */
function td(string $key): array
{
    $dict = load_i18n();
    $val = $dict[$key] ?? [];
    return is_array($val) ? $val : [];
}

/** Vyberie jazykové pole z DB riadku, napr. field($project, 'title') -> title_sk / title_cs / title_en; prázdne nahradí slovenským. */
function field(array $row, string $base): string
{
    $key = $base . '_' . current_lang();
    $val = (string)($row[$key] ?? '');
    return trim($val) !== '' ? $val : (string)($row[$base . '_sk'] ?? '');
}

/** Skratka pre názov kategórie naviazanej na projekt (category_name_sk/category_name_en z JOINu). */
function cat_name(array $projectRow): string
{
    return field($projectRow, 'category_name');
}

/** Cover obrázok projektu s bezpečným fallbackom, ak admin zatiaľ nenahral fotku. */
function cover_image(array $projectRow): string
{
    if (!empty($projectRow['cover_image'])) {
        return $projectRow['cover_image'];
    }
    $cat = $projectRow['category_slug'] ?? 'web';
    return '/assets/img/placeholder.php?title=' . urlencode(field($projectRow, 'title')) . '&cat=' . urlencode($cat);
}

/** Adresa tej istej stránky v inom jazyku (absolútna, aby ju prepisovanie odkazov nechalo tak). */
function lang_url(string $lang): string
{
    $qs = $_GET;
    unset($qs['lang']);
    if (request_path() !== '/projekt' && request_path() !== '/clanok') unset($qs['slug']);
    return site_url(lang_path(request_path(), $lang)) . ($qs ? '?' . http_build_query($qs) : '');
}

/* ---------- misc helpers ---------- */

function slugify(string $text): string
{
    $map = [
        'á'=>'a','ä'=>'a','č'=>'c','ď'=>'d','é'=>'e','í'=>'i','ĺ'=>'l','ľ'=>'l','ň'=>'n',
        'ě'=>'e','ř'=>'r','ů'=>'u','Ě'=>'e','Ř'=>'r','Ů'=>'u',
        'ó'=>'o','ô'=>'o','ŕ'=>'r','š'=>'s','ť'=>'t','ú'=>'u','ý'=>'y','ž'=>'z',
        'Á'=>'a','Ä'=>'a','Č'=>'c','Ď'=>'d','É'=>'e','Í'=>'i','Ĺ'=>'l','Ľ'=>'l','Ň'=>'n',
        'Ó'=>'o','Ô'=>'o','Ŕ'=>'r','Š'=>'s','Ť'=>'t','Ú'=>'u','Ý'=>'y','Ž'=>'z',
    ];
    $text = strtr($text, $map);
    $text = strtolower($text);
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    return trim($text, '-');
}

function excerpt(string $text, int $len = 140): string
{
    $text = trim($text);
    if (mb_strlen($text) <= $len) {
        return $text;
    }
    return mb_substr($text, 0, $len) . '…';
}

function format_date(string $sqlDate): string
{
    $ts = strtotime($sqlDate);
    return $ts ? date('j.n.Y', $ts) : $sqlDate;
}

/**
 * Upraví URL z formulára: doplní https://, ak chýba. Prázdny vstup vráti '' (pole je nepovinné),
 * neplatnú adresu vráti null.
 */
function normalize_url(string $raw): ?string
{
    $url = trim($raw);
    if ($url === '') {
        return '';
    }
    if (!preg_match('#^https?://#i', $url)) {
        $url = 'https://' . $url;
    }
    return filter_var($url, FILTER_VALIDATE_URL) && str_contains((string)parse_url($url, PHP_URL_HOST), '.') ? $url : null;
}

function redirect(string $url): void
{
    header('Location: ' . lang_path($url));
    exit;
}

/** Presmeruje hneď a pomalú prácu (e-maily) dokončí až potom, aby návštevník nečakal. */
function redirect_then(string $url, callable $later): void
{
    ignore_user_abort(true);
    header('Location: ' . lang_path($url));
    session_write_close();
    if (function_exists('fastcgi_finish_request')) {
        fastcgi_finish_request();
    } else {
        header('Content-Length: 0');
        header('Connection: close');
        while (ob_get_level()) {
            ob_end_clean();
        }
        flush();
    }
    $later();
    exit;
}

/* ---------- cenová kalkulačka (ponuka.php) ---------- */

function pricing(): array
{
    static $cfg = null;
    return $cfg ??= require __DIR__ . '/pricing.php';
}

/** Vyberie text z cenníka v aktuálnom jazyku (['sk' => ..., 'cs' => ..., 'en' => ...]). */
function pl(array $labels): string
{
    return $labels[current_lang()] ?? $labels['sk'] ?? '';
}

function format_price(int $eur): string
{
    return number_format($eur, 0, ',', "\u{00A0}") . "\u{00A0}€";
}

/**
 * Stránky z konfigurátora: vrátia [počet, text do súhrnu].
 * Počet = zakliknuté stránky + "ďalšie iné"; pri "neviem" sa ráta základný rozsah.
 */
function quote_pages(array $in, array $type): array
{
    $cfg = pricing();
    if (!empty($in['pages_unsure'])) {
        return [$type['pages']['included'], t('quote.pages_unsure_item')];
    }
    $names = [];
    foreach (array_intersect_key($cfg['page_list'], array_flip(array_map('strval', (array)($in['pagelist'] ?? [])))) as $page) {
        $names[] = pl($page['label']);
    }
    $extra = max(0, min(20, (int)($in['pages_extra'] ?? 0)));
    if ($extra) {
        $names[] = sprintf(t('quote.pages_more_item'), $extra);
    }
    $count = max(1, min($type['pages']['max'], count($names) - ($extra ? 1 : 0) + $extra));
    return [$count, sprintf(t('quote.pages_item'), $count) . ($names ? ' (' . implode(', ', $names) . ')' : '')];
}

/**
 * Zoznam toho, čo si návštevník vybral (bez cien) — zobrazuje sa v súhrne na ponuka.php.
 * Rovnakú logiku má assets/js/ponuka.js.
 */
function quote_selection(array $in): array
{
    $cfg = pricing();
    $typeKey = isset($cfg['types'][$in['type'] ?? '']) ? $in['type'] : array_key_first($cfg['types']);
    $type = $cfg['types'][$typeKey];
    $out = [pl($type['label'])];

    if (!empty($type['pages'])) {
        $out[] = quote_pages($in, $type)[1];
    }
    if (!empty($type['products'])) {
        $p = $cfg['products'][$in['products'] ?? ''] ?? reset($cfg['products']);
        $out[] = pl($p['label']);
    }
    $chosen = array_map('strval', (array)($in['features'] ?? []));
    foreach ($cfg['feature_groups'] as $group) {
        if (in_array($typeKey, $group['types'], true)) {
            foreach ($group['items'] as $key => $item) {
                if (in_array($key, $chosen, true)) {
                    $out[] = pl($item['label']);
                }
            }
        }
    }
    $langs = (int)($in['languages'] ?? 0);
    if ($langs > 0 && isset($cfg['languages']['options'][$langs])) {
        $out[] = t('quote.languages') . ': ' . pl($cfg['languages']['options'][$langs]);
    }
    $careKey = isset($cfg['care'][$in['care'] ?? '']) ? $in['care'] : array_key_first($cfg['care']);
    if ($careKey !== array_key_first($cfg['care'])) {
        $out[] = pl($cfg['care'][$careKey]['label']);
    }
    if (!empty($in['express'])) {
        $out[] = pl($cfg['express']['label']);
    }
    return $out;
}

/**
 * Interný cenový odhad z volieb formulára — len do správy pre admina, klient ho nevidí.
 * Neznáme alebo pre daný typ nepovolené voľby ignoruje.
 */
function quote_estimate(array $in): array
{
    $cfg = pricing();
    $typeKey = isset($cfg['types'][$in['type'] ?? '']) ? $in['type'] : array_key_first($cfg['types']);
    $type = $cfg['types'][$typeKey];
    $items = [['label' => pl($type['label']), 'price' => $type['price'], 'from' => !empty($type['from'])]];

    if (!empty($type['pages'])) {
        $pages = quote_pages($in, $type)[0];
        $extra = max(0, $pages - $type['pages']['included']);
        if ($extra) {
            $items[] = ['label' => sprintf(t('quote.extra_pages'), $extra), 'price' => $extra * $type['pages']['per_page'], 'from' => false];
        }
    }
    if (!empty($type['products'])) {
        $p = $cfg['products'][$in['products'] ?? ''] ?? reset($cfg['products']);
        if ($p['price']) {
            $items[] = ['label' => pl($p['label']), 'price' => $p['price'], 'from' => false];
        }
    }

    $chosen = array_map('strval', (array)($in['features'] ?? []));
    foreach ($cfg['feature_groups'] as $group) {
        if (!in_array($typeKey, $group['types'], true)) {
            continue;
        }
        foreach ($group['items'] as $key => $item) {
            if (in_array($key, $chosen, true)) {
                $items[] = ['label' => pl($item['label']), 'price' => $item['price'], 'from' => !empty($item['from'])];
            }
        }
    }

    $langs = (int)($in['languages'] ?? 0);
    if ($langs > 0 && isset($cfg['languages']['options'][$langs])) {
        $items[] = ['label' => pl($cfg['languages']['options'][$langs]), 'price' => $langs * $cfg['languages']['per'], 'from' => false];
    }

    $one = array_sum(array_column($items, 'price'));
    if (!empty($in['express'])) {
        $surcharge = (int)round($one * $cfg['express']['factor']);
        $items[] = ['label' => pl($cfg['express']['label']), 'price' => $surcharge, 'from' => false];
        $one += $surcharge;
    }

    $care = $cfg['care'][$in['care'] ?? ''] ?? reset($cfg['care']);

    return [
        'type' => $typeKey,
        'items' => $items,
        'min' => (int)(round($one / 10) * 10),
        'max' => (int)(round($one * $cfg['range_factor'] / 10) * 10),
        'monthly' => $care['price'],
        'care_label' => pl($care['label']),
    ];
}

/* ---------- CSRF ---------- */

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . h(csrf_token()) . '">';
}

function csrf_verify(): bool
{
    $sent = $_POST['csrf_token'] ?? '';
    return !empty($sent) && !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $sent);
}

/* ---------- auth ---------- */

function admin_exists(): bool
{
    $count = db()->query('SELECT COUNT(*) FROM admin_users')->fetchColumn();
    return (int)$count > 0;
}

function is_logged_in(): bool
{
    return !empty($_SESSION['admin_id']);
}

function require_login(): void
{
    if (!admin_exists()) {
        redirect('/admin/login.php');
    }
    if (!is_logged_in()) {
        redirect('/admin/login.php');
    }
}

function attempt_login(string $username, string $password): bool
{
    $stmt = db()->prepare('SELECT * FROM admin_users WHERE username = ?');
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = $user['id'];
        $_SESSION['admin_username'] = $user['username'];
        return true;
    }
    return false;
}

/* ---------- uploads ---------- */

function handle_image_upload(string $fieldKey): ?string
{
    if (empty($_FILES[$fieldKey])) {
        return null;
    }
    return handle_single_upload($_FILES[$fieldKey]);
}

function handle_single_upload(array $file): ?string
{
    if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > MAX_UPLOAD_BYTES) {
        return null;
    }
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ALLOWED_IMAGE_EXT, true)) {
        return null;
    }
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    if (!in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
        return null;
    }
    if (!is_dir(UPLOADS_DIR)) {
        mkdir(UPLOADS_DIR, 0755, true);
    }
    $name = bin2hex(random_bytes(12)) . '.' . $ext;
    if (!move_uploaded_file($file['tmp_name'], UPLOADS_DIR . '/' . $name)) {
        return null;
    }
    return UPLOADS_URL . '/' . $name;
}

/** Nahrá viacero súborov z input[name="field[]" multiple], vráti pole URL ciest. */
function handle_multi_upload(string $fieldKey): array
{
    if (empty($_FILES[$fieldKey]) || !is_array($_FILES[$fieldKey]['name'])) {
        return [];
    }
    $paths = [];
    $count = count($_FILES[$fieldKey]['name']);
    for ($i = 0; $i < $count; $i++) {
        $file = [
            'name' => $_FILES[$fieldKey]['name'][$i],
            'type' => $_FILES[$fieldKey]['type'][$i],
            'tmp_name' => $_FILES[$fieldKey]['tmp_name'][$i],
            'error' => $_FILES[$fieldKey]['error'][$i],
            'size' => $_FILES[$fieldKey]['size'][$i],
        ];
        $path = handle_single_upload($file);
        if ($path) {
            $paths[] = $path;
        }
    }
    return $paths;
}

/* ---------- data access ---------- */

function get_categories(): array
{
    return db()->query('SELECT * FROM categories ORDER BY sort_order ASC')->fetchAll(PDO::FETCH_ASSOC);
}

function get_category_by_slug(string $slug): ?array
{
    $stmt = db()->prepare('SELECT * FROM categories WHERE slug = ?');
    $stmt->execute([$slug]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row ?: null;
}

function get_projects(?string $categorySlug = null, ?int $limit = null, bool $featuredOnly = false): array
{
    $sql = 'SELECT p.*, c.slug AS category_slug, c.name_sk AS category_name_sk, c.name_cs AS category_name_cs, c.name_en AS category_name_en
            FROM projects p JOIN categories c ON c.id = p.category_id WHERE 1=1';
    $params = [];
    if ($categorySlug) {
        $sql .= ' AND c.slug = ?';
        $params[] = $categorySlug;
    }
    if ($featuredOnly) {
        $sql .= ' AND p.featured = 1';
    }
    $sql .= ' ORDER BY p.sort_order ASC, p.id DESC';
    if ($limit) {
        $sql .= ' LIMIT ' . (int)$limit;
    }
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return array_map('localize_client', $stmt->fetchAll(PDO::FETCH_ASSOC));
}

/** Klient má okrem spoločného názvu voliteľne český tvar (napr. "Soukromí klienti"). */
function localize_client(array $row): array
{
    if (current_lang() === 'cs' && !empty($row['client_cs'])) {
        $row['client'] = $row['client_cs'];
    }
    // všeobecné označenia klientov (nie názvy firiem) preložené do angličtiny
    if (current_lang() === 'en') {
        $row['client'] = strtr((string)($row['client'] ?? ''), ['Súkromní klienti' => 'Private clients', 'Súkromný klient' => 'Private client', 'Organizátori podujatí' => 'Event organisers']);
    }
    return $row;
}

function get_project_by_slug(string $slug): ?array
{
    $stmt = db()->prepare('SELECT p.*, c.slug AS category_slug, c.name_sk AS category_name_sk, c.name_cs AS category_name_cs, c.name_en AS category_name_en
        FROM projects p JOIN categories c ON c.id = p.category_id WHERE p.slug = ?');
    $stmt->execute([$slug]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row ? localize_client($row) : null;
}

/** Právne texty (ochrana osobných údajov, cookies) v aktuálnom jazyku. */
function legal_content(string $page): array
{
    static $dict = [];
    $lang = current_lang();
    if (!isset($dict[$lang])) {
        $file = __DIR__ . '/i18n/legal_' . $lang . '.php';
        $dict[$lang] = is_file($file) ? require $file : [];
    }
    return $dict[$lang][$page] ?? [];
}

/** Rovnaké inline formátovanie ako v blogu: **tučné** v escapovanom texte. */
function legal_inline(string $s): string
{
    return preg_replace('/\*\*(.+?)\*\*/u', '<strong>$1</strong>', h($s));
}

/* ---------- SEO ---------- */

/** Absolútna adresa webu (https podľa požiadavky), bez koncového lomítka. */
function site_base(): string
{
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    return ($https ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost');
}

function site_url(string $path = '/'): string
{
    return site_base() . '/' . ltrim($path, '/');
}

/** Kanonická adresa aktuálnej stránky v aktuálnom jazyku, bez zbytočných query parametrov. */
function canonical_url(?string $lang = null): string
{
    $keep = [];
    foreach (['slug'] as $k) {
        if (in_array(request_path(), ['/projekt', '/clanok'], true) && isset($_GET[$k]) && is_string($_GET[$k]) && $_GET[$k] !== '') {
            $keep[$k] = $_GET[$k];
        }
    }
    return site_base() . lang_path(request_path(), $lang) . ($keep ? '?' . http_build_query($keep) : '');
}

/** Vstupné SEO stránky (inc/landing.php). Pre češtinu sa texty nahradia z inc/landing_cs.php. */
function landing_pages(): array
{
    static $pages = null;
    if ($pages === null) {
        $pages = array_merge(require __DIR__ . '/landing.php', require __DIR__ . '/landing_more.php');
        if (current_lang() !== 'sk') {
            $pages = array_replace($pages, require __DIR__ . '/landing_' . current_lang() . '.php');
        }
    }
    return $pages;
}

/* ---------- blog ---------- */

/** Zverejnené články, najnovšie prvé. */
function get_posts(?int $limit = null, ?int $excludeId = null): array
{
    $sql = "SELECT * FROM posts WHERE is_published = 1 AND published_at <= date('now')";
    $params = [];
    if ($excludeId) {
        $sql .= ' AND id != ?';
        $params[] = $excludeId;
    }
    $sql .= ' ORDER BY published_at DESC, id DESC';
    if ($limit) {
        $sql .= ' LIMIT ' . (int)$limit;
    }
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function get_post_by_slug(string $slug, bool $includeDrafts = false): ?array
{
    $sql = 'SELECT * FROM posts WHERE slug = ?' . ($includeDrafts ? '' : " AND is_published = 1 AND published_at <= date('now')");
    $stmt = db()->prepare($sql);
    $stmt->execute([$slug]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row ?: null;
}

/** Text článku v aktuálnom jazyku; ak chýba preklad, použije sa slovenský. */
function post_text(array $post, string $base): string
{
    $val = trim((string)($post[$base . '_' . current_lang()] ?? ''));
    return $val !== '' ? $val : (string)($post[$base . '_sk'] ?? '');
}

/** Obrázok článku; bez nahratej fotky sa použije generovaný placeholder podľa témy. */
function post_cover(array $post): string
{
    if (!empty($post['cover_image'])) {
        return $post['cover_image'];
    }
    $cat = in_array($post['topic'], ['web', 'socialne-siete', 'grafika', 'foto'], true) ? $post['topic'] : 'web';
    return '/assets/img/placeholder.php?title=' . urlencode(post_text($post, 'title')) . '&cat=' . urlencode($cat) . '&seed=' . urlencode($post['slug']);
}

/** Odhad času čítania v minútach (cca 200 slov za minútu). */
function reading_minutes(string $text): int
{
    return max(1, (int)ceil(str_word_count(strip_tags($text), 0, 'áäčďéíĺľňóôŕšťúýžÁÄČĎÉÍĹĽŇÓÔŔŠŤÚÝŽ') / 200));
}

/**
 * Jednoduchý formát článku (výstup je vždy escapovaný):
 *   prázdny riadok = nový odsek      "## " / "### " = nadpis
 *   "- " / "1. " = zoznam            "> " = zvýraznený citát / tip
 *   "![popis](/cesta/obrazok.jpg)" = obrázok s popiskom
 *   "[[projekt:slug]]" = karta projektu z portfólia
 *   **tučné**, *kurzíva*
 * $toc sa naplní zoznamom nadpisov sekcií [['id' => ..., 'title' => ...]] pre obsah článku.
 */
function render_post_body(string $text, ?array &$toc = null): string
{
    $toc = [];
    $usedIds = [];
    $inline = function (string $s): string {
        $s = h($s);
        $s = preg_replace('/\*\*(.+?)\*\*/u', '<strong>$1</strong>', $s);
        return preg_replace('/(?<!\*)\*(?!\s)(.+?)(?<!\s)\*(?!\*)/u', '<em>$1</em>', $s);
    };
    $out = '';
    $blocks = preg_split('/\R{2,}/u', trim(str_replace("\r\n", "\n", $text))) ?: [];
    foreach ($blocks as $block) {
        $block = trim($block);
        if ($block === '') {
            continue;
        }
        if (str_starts_with($block, '## ')) {
            $title = trim(substr($block, 3));
            $id = slugify($title) ?: 'sekcia';
            $base = $id;
            for ($n = 2; isset($usedIds[$id]); $n++) {
                $id = $base . '-' . $n;
            }
            $usedIds[$id] = true;
            $toc[] = ['id' => $id, 'title' => $title];
            $out .= '<h2 id="' . h($id) . '">' . $inline($title) . "</h2>\n";
            continue;
        }
        if (str_starts_with($block, '### ')) {
            $out .= '<h3>' . $inline(substr($block, 4)) . "</h3>\n";
            continue;
        }
        if (preg_match('/^!\[(.*?)\]\((\/[^)\s]+|https?:\/\/[^)\s]+)\)$/u', $block, $m)) {
            $out .= '<figure class="post-figure"><img src="' . h($m[2]) . '" alt="' . h($m[1]) . '" loading="lazy">'
                . ($m[1] !== '' ? '<figcaption>' . h($m[1]) . '</figcaption>' : '') . "</figure>\n";
            continue;
        }
        if (preg_match('/^\[\[projekt:([a-z0-9-]+)\]\]$/', $block, $m)) {
            $p = get_project_by_slug($m[1]);
            if ($p) {
                $out .= '<a class="post-embed" href="/projekt?slug=' . urlencode($p['slug']) . '">'
                    . '<img src="' . h(thumb(cover_image($p))) . '" alt="" loading="lazy" decoding="async">'
                    . '<span class="post-embed__text"><small>' . h(t('blog.embed_label')) . '</small>'
                    . '<strong>' . h(field($p, 'title')) . '</strong>'
                    . '<em>' . h(t('blog.embed_view')) . '</em></span></a>' . "\n";
            }
            continue;
        }
        if (str_starts_with($block, '> ')) {
            $quote = implode(' ', array_map(fn($l) => ltrim(preg_replace('/^>\s?/', '', $l)), explode("\n", $block)));
            $out .= '<blockquote class="post-callout"><p>' . $inline($quote) . "</p></blockquote>\n";
            continue;
        }
        $lines = preg_split('/\n/u', $block) ?: [];
        $isUl = count(array_filter($lines, fn($l) => str_starts_with(ltrim($l), '- '))) === count($lines);
        $isOl = count(array_filter($lines, fn($l) => preg_match('/^\s*\d+\.\s/u', $l))) === count($lines);
        if ($isUl || $isOl) {
            $items = '';
            foreach ($lines as $l) {
                $items .= '<li>' . $inline($isUl ? substr(ltrim($l), 2) : preg_replace('/^\s*\d+\.\s/u', '', $l)) . '</li>';
            }
            $out .= ($isUl ? "<ul>$items</ul>" : "<ol>$items</ol>") . "\n";
            continue;
        }
        $out .= '<p>' . $inline(implode(' ', array_map('trim', $lines))) . "</p>\n";
    }
    return $out;
}

/**
 * Rozpozná obrázok typu "mobilný náhľad" (telefón na tmavom ružovom gradiente) podľa farby po okrajoch.
 * Takéto obrázky sa na detaile projektu nezobrazujú v okne prehliadača, ale vo vlastnom bloku.
 */
function is_mobile_mockup(string $file): bool
{
    if (!is_file($file) || !function_exists('imagecreatefromstring')) {
        return false;
    }
    $im = @imagecreatefromstring((string)file_get_contents($file));
    if (!$im) {
        return false;
    }
    $w = imagesx($im);
    $h = imagesy($im);
    $px = function (float $x, float $y) use ($im, $w, $h): array {
        $c = imagecolorat($im, (int)($x * ($w - 1)), (int)($y * ($h - 1)));
        return [($c >> 16) & 255, ($c >> 8) & 255, $c & 255];
    };
    $near = fn(array $a, array $b, int $tol) => abs($a[0] - $b[0]) <= $tol && abs($a[1] - $b[1]) <= $tol && abs($a[2] - $b[2]) <= $tol;
    $ok = $near($px(0.03, 0.5), [11, 11, 13], 10) && $near($px(0.97, 0.5), [42, 16, 29], 14);
    imagedestroy($im);
    return $ok;
}

function get_project_images(int $projectId): array
{
    $stmt = db()->prepare('SELECT * FROM project_images WHERE project_id = ? ORDER BY sort_order ASC');
    $stmt->execute([$projectId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/* ---------- icons (inline SVG, stroke style) ---------- */

function icon(string $name, string $class = 'icon'): string
{
    $paths = [
        'code'        => '<polyline points="8 6 2 12 8 18"></polyline><polyline points="16 6 22 12 16 18"></polyline>',
        'sliders'     => '<line x1="4" y1="21" x2="4" y2="14"></line><line x1="4" y1="10" x2="4" y2="3"></line><line x1="12" y1="21" x2="12" y2="12"></line><line x1="12" y1="8" x2="12" y2="3"></line><line x1="20" y1="21" x2="20" y2="16"></line><line x1="20" y1="12" x2="20" y2="3"></line><circle cx="4" cy="12" r="2"></circle><circle cx="12" cy="10" r="2"></circle><circle cx="20" cy="14" r="2"></circle>',
        'share'       => '<circle cx="18" cy="5" r="3"></circle><circle cx="6" cy="12" r="3"></circle><circle cx="18" cy="19" r="3"></circle><line x1="8.6" y1="10.5" x2="15.4" y2="6.5"></line><line x1="8.6" y1="13.5" x2="15.4" y2="17.5"></line>',
        'palette'     => '<circle cx="12" cy="12" r="9"></circle><circle cx="8.5" cy="10.5" r="1.2" fill="currentColor" stroke="none"></circle><circle cx="12" cy="8" r="1.2" fill="currentColor" stroke="none"></circle><circle cx="15.5" cy="10.5" r="1.2" fill="currentColor" stroke="none"></circle><path d="M8 15c1 1.2 2.4 1.5 4 1.5 2.2 0 3-1 3-2.2 0-1-1-1.3-1-2.3 0-1.3 1.2-1.5 2.5-1.3"></path>',
        'camera'      => '<path d="M4 8h3l1.5-2h7L17 8h3a1 1 0 0 1 1 1v10a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V9a1 1 0 0 1 1-1z"></path><circle cx="12" cy="14" r="3.5"></circle>',
        'drone'       => '<circle cx="5" cy="5" r="2.2"></circle><circle cx="19" cy="5" r="2.2"></circle><circle cx="5" cy="19" r="2.2"></circle><circle cx="19" cy="19" r="2.2"></circle><line x1="6.6" y1="6.6" x2="10.5" y2="10.5"></line><line x1="17.4" y1="6.6" x2="13.5" y2="10.5"></line><line x1="6.6" y1="17.4" x2="10.5" y2="13.5"></line><line x1="17.4" y1="17.4" x2="13.5" y2="13.5"></line><rect x="10" y="10" width="4" height="4" rx="1"></rect>',
        'arrow-right' => '<line x1="4" y1="12" x2="20" y2="12"></line><polyline points="14 6 20 12 14 18"></polyline>',
        'arrow-up-right' => '<line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline>',
        'check'       => '<polyline points="20 6 9 17 4 12"></polyline>',
        'menu'        => '<line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="18" x2="21" y2="18"></line>',
        'x'           => '<line x1="5" y1="5" x2="19" y2="19"></line><line x1="19" y1="5" x2="5" y2="19"></line>',
        'mail'        => '<rect x="3" y="5" width="18" height="14" rx="2"></rect><polyline points="3 7 12 13 21 7"></polyline>',
        'whatsapp'    => '<path d="M3 21l1.7-5A8.5 8.5 0 1 1 8 19.3L3 21z"></path><path d="M9 9.5c0 3 2.5 5.5 5.5 5.5l1-1.5-2-1-.8.8a4 4 0 0 1-2-2l.8-.8-1-2L9 9.5z"></path>',
        'calendar'    => '<rect x="3" y="5" width="18" height="16" rx="2"></rect><line x1="3" y1="10" x2="21" y2="10"></line><line x1="8" y1="3" x2="8" y2="7"></line><line x1="16" y1="3" x2="16" y2="7"></line>',
        'phone'       => '<path d="M5 4h3.5l1.5 4-2 1.5a12 12 0 0 0 6.5 6.5l1.5-2 4 1.5V19a2 2 0 0 1-2 2C10.5 21 3 13.5 3 6a2 2 0 0 1 2-2z"></path>',
        'map-pin'     => '<path d="M12 21s-6.5-6.1-6.5-11A6.5 6.5 0 0 1 18.5 10c0 4.9-6.5 11-6.5 11z"></path><circle cx="12" cy="10" r="2.3"></circle>',
        'star'        => '<polygon points="12 2 15 9 22 9.5 16.5 14 18.5 21 12 17 5.5 21 7.5 14 2 9.5 9 9"></polygon>',
        'play'        => '<polygon points="6 4 20 12 6 20"></polygon>',
        'chevron-down'=> '<polyline points="6 9 12 15 18 9"></polyline>',
        'globe'       => '<circle cx="12" cy="12" r="9"></circle><line x1="3" y1="12" x2="21" y2="12"></line><path d="M12 3c2.5 2.7 4 6 4 9s-1.5 6.3-4 9c-2.5-2.7-4-6-4-9s1.5-6.3 4-9z"></path>',
        'instagram'   => '<rect x="3" y="3" width="18" height="18" rx="5"></rect><circle cx="12" cy="12" r="4"></circle><circle cx="17.3" cy="6.7" r="1" fill="currentColor" stroke="none"></circle>',
        'facebook'    => '<path d="M14 9h3V5h-3a4 4 0 0 0-4 4v2H7v4h3v6h4v-6h3l1-4h-4V9a1 1 0 0 1 1-1z"></path>',
        'quote'       => '<path d="M9 7c-2.5 0-4.5 2-4.5 4.5S6.5 16 9 16" ></path><path d="M6 11c0-2.5 1.5-4.5 4-5.5"></path><path d="M18 7c-2.5 0-4.5 2-4.5 4.5S15.5 16 18 16"></path><path d="M15 11c0-2.5 1.5-4.5 4-5.5"></path>',
        'clock'       => '<circle cx="12" cy="12" r="9"></circle><polyline points="12 7 12 12 16 14"></polyline>',
        'layers'      => '<polygon points="12 3 21 8 12 13 3 8"></polygon><polyline points="3 13 12 18 21 13"></polyline><polyline points="3 17.5 12 22.5 21 17.5"></polyline>',
        'trending-up' => '<polyline points="3 17 10 10 14 14 21 6"></polyline><polyline points="15 6 21 6 21 12"></polyline>',
        'search'      => '<circle cx="11" cy="11" r="7"></circle><line x1="16.2" y1="16.2" x2="21" y2="21"></line>',
        'shield'      => '<path d="M12 3l8 3v6c0 4.6-3.4 8.2-8 9-4.6-.8-8-4.4-8-9V6l8-3z"></path><polyline points="8.5 12 11 14.5 15.5 10"></polyline>',
    ];
    $inner = $paths[$name] ?? $paths['star'];
    return '<svg class="' . h($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $inner . '</svg>';
}

/**
 * Zmenšený náhľad nahratej fotky (WebP) pre karty a zoznamy — cachuje sa do /uploads/thumbs/.
 * Ak sa náhľad nedá vytvoriť (iný zdroj, chýba GD/WebP), vráti pôvodnú adresu.
 */
function thumb(string $src, int $width = 640): string
{
    if (strpos($src, UPLOADS_URL . '/') !== 0 || !function_exists('imagewebp') || !function_exists('imagecreatefromstring')) {
        return $src;
    }
    $name = pathinfo($src, PATHINFO_FILENAME);
    $rel = '/uploads/thumbs/' . $width . '-' . $name . '.webp';
    $dst = SITE_ROOT . $rel;
    $orig = SITE_ROOT . $src;
    if (is_file($dst) && (!is_file($orig) || filemtime($dst) >= filemtime($orig))) {
        return $rel;
    }
    if (!is_file($orig)) {
        return $src;
    }
    $im = @imagecreatefromstring((string)file_get_contents($orig));
    if (!$im) {
        return $src;
    }
    if (imagesx($im) > $width) {
        $scaled = imagescale($im, $width, -1, IMG_BICUBIC);
        if ($scaled) {
            imagedestroy($im);
            $im = $scaled;
        }
    }
    if (!is_dir(dirname($dst))) {
        @mkdir(dirname($dst), 0755, true);
    }
    imagepalettetotruecolor($im);
    $ok = @imagewebp($im, $dst, 78);
    imagedestroy($im);
    return $ok ? $rel : $src;
}

/**
 * Odtieň (0–360) najvýraznejšej farby obrázka — pozadie projektu v archíve sa tak ladí k jeho webu.
 * Pri čiernobielych a bielych obrázkoch vráti ružovú zo značky.
 */
function image_hue(string $src): int
{
    static $cache = [];
    if (isset($cache[$src])) {
        return $cache[$src];
    }
    $file = SITE_ROOT . thumb($src, 640);
    if (!function_exists('imagecreatefromstring') || !is_file($file) || !($img = @imagecreatefromstring((string)file_get_contents($file)))) {
        return $cache[$src] = 336;
    }
    $small = imagescale($img, 32, 20);
    $x = $y = $weight = 0.0;
    for ($i = 0; $i < 32; $i++) {
        for ($j = 0; $j < imagesy($small); $j++) {
            $c = imagecolorsforindex($small, imagecolorat($small, $i, $j));
            $max = max($c['red'], $c['green'], $c['blue']);
            $d = $max - min($c['red'], $c['green'], $c['blue']);
            if ($d < 24) {
                continue; // sivé body farbu neurčujú
            }
            $h = match ($max) {
                $c['red'] => fmod(($c['green'] - $c['blue']) / $d + 6, 6),
                $c['green'] => ($c['blue'] - $c['red']) / $d + 2,
                default => ($c['red'] - $c['green']) / $d + 4,
            } * 60;
            $w = ($d / 255) ** 2;
            $x += cos(deg2rad($h)) * $w;
            $y += sin(deg2rad($h)) * $w;
            $weight += $w;
        }
    }
    if ($weight < 1.5) {
        return $cache[$src] = 336;
    }
    $hue = (int)round(fmod(rad2deg(atan2($y, $x)) + 360, 360));
    return $cache[$src] = ($hue > 255 && $hue < 320) ? 336 : $hue; // fialovú na web nechceme
}

/** Témy dopytu — web má konfigurátor, ostatné idú do kontaktného formulára. */
function contact_topics(): array
{
    $list = [
        'web'      => ['code', 'Web alebo e-shop', 'Web nebo e-shop', 'Website or e-shop'],
        'redizajn' => ['layers', 'Redizajn webu', 'Redesign webu', 'Website redesign'],
        'seo'      => ['search', 'SEO a rýchlosť', 'SEO a rychlost', 'SEO and speed'],
        'sprava'   => ['shield', 'Správa webu', 'Správa webu', 'Website care'],
        'reklama'  => ['trending-up', 'Reklama (Facebook, Instagram)', 'Reklama (Facebook, Instagram)', 'Ads (Facebook, Instagram)'],
        'siete'    => ['share', 'Sociálne siete', 'Sociální sítě', 'Social media'],
        'foto'     => ['camera', 'Fotografie', 'Fotografie', 'Photography'],
        'grafika'  => ['palette', 'Logo a grafika', 'Logo a grafika', 'Logo and design'],
    ];
    $col = ['sk' => 1, 'cs' => 2, 'en' => 3][current_lang()] ?? 1;
    return array_map(fn($t) => ['icon' => $t[0], 'label' => $t[$col]], $list);
}

/** Kam vedie dopyt na danú tému. */
function topic_url(string $topic): string
{
    if ($topic === 'web') return '/ponuka';
    return '/kontakt' . ($topic !== '' ? '?tema=' . urlencode($topic) : '') . '#dopyt';
}

/** Téma dopytu podľa služby alebo landing stránky. */
function topic_for(string $slug): string
{
    if (str_contains($slug, 'fotografia') || $slug === 'foto') return 'foto';
    return [
        'seo' => 'seo', 'seo-optimalizacia' => 'seo', 'zrychlenie-webu' => 'seo',
        'sprava-webu' => 'sprava', 'redizajn-webu' => 'redizajn',
        'socialne-siete' => 'siete', 'grafika' => 'grafika', 'graficky-dizajn' => 'grafika',
    ][$slug] ?? 'web';
}

/** Kľúč obrázka pre zdieľanie (assets/img/og/{jazyk}/{kľúč}.jpg) podľa adresy stránky. */
function og_key(): string
{
    $key = trim(request_path(), '/') ?: 'home';
    if (in_array(request_path(), ['/projekt', '/clanok'], true) && isset($_GET['slug']) && is_string($_GET['slug'])) {
        $key .= '-' . $_GET['slug'];
    }
    return preg_replace('/[^a-z0-9-]+/i', '-', $key);
}
