<?php
require_once __DIR__ . '/inc/functions.php';
http_response_code(404);

$pageTitle = t('error404.title') . ' — Clicki';
$activeNav = '';
$noindex = true;

require __DIR__ . '/templates/header.php';
?>

<?php
$hero = ['eyebrow' => '404', 'title' => h(t('error404.title')), 'lead' => t('error404.subtitle'),
    'shapes' => ['lost' => '404', 'seo' => '?', 'logo' => 'Clicki'],
    'actions' => '<a href="/" class="btn btn--primary">' . h(t('error404.button')) . ' ' . icon('arrow-right') . '</a>'];
require __DIR__ . '/templates/sub-hero.php';
?>

<?php require __DIR__ . '/templates/footer.php'; ?>
