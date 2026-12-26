<?php
/** XML sitemap pre vyhľadávače: stránky, vstupné SEO stránky, projekty a články blogu (dostupná aj ako /sitemap.xml). */
require_once __DIR__ . '/inc/functions.php';

$urls = [];
$all = array_keys(LANGS);
foreach (['/', '/sluzby', '/portfolio', '/o-nas', '/kontakt', '/ponuka', '/blog', '/konzultacia', '/gdpr', '/cookies'] as $path) {
    $urls[] = [$path, null, $path === '/' ? '1.0' : '0.7', $all];
}
foreach (array_keys(landing_pages()) as $slug) {
    $urls[] = ['/' . $slug, null, '0.9', $all];
}
foreach (get_projects() as $p) {
    $urls[] = ['/projekt?slug=' . urlencode($p['slug']), substr((string)$p['created_at'], 0, 10), '0.6', $all];
}
foreach (get_posts() as $post) {
    $urls[] = ['/clanok?slug=' . urlencode($post['slug']), $post['published_at'], '0.6', array_values(array_filter($all, fn($l) => $l === 'sk' || trim((string)($post['body_' . $l] ?? '')) !== ''))];
}

header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">' . "\n";
$xml = static fn(string $s): string => htmlspecialchars($s, ENT_XML1);
foreach ($urls as [$path, $mod, $prio, $langs]) {
    $alternates = '';
    foreach ($langs as $l) {
        $alternates .= '<xhtml:link rel="alternate" hreflang="' . $l . '" href="' . $xml(site_url(lang_path($path, $l))) . '"/>';
    }
    $alternates .= '<xhtml:link rel="alternate" hreflang="x-default" href="' . $xml(site_url(lang_path($path, in_array('en', $langs, true) ? 'en' : 'sk'))) . '"/>';
    foreach ($langs as $l) {
        echo '  <url><loc>' . $xml(site_url(lang_path($path, $l))) . '</loc>'
            . ($mod ? '<lastmod>' . h($mod) . '</lastmod>' : '')
            . '<priority>' . $prio . '</priority>' . $alternates . '</url>' . "\n";
    }
}
echo "</urlset>\n";
