<?php
/**
 * Očakáva (voliteľne) premenné nastavené pred include:
 * $pageTitle, $pageDesc, $activeNav ('home'|'services'|'portfolio'|'about'|'contact'), $bodyClass
 */
$lang = current_lang();
$pageTitle = $pageTitle ?? t('meta.site_title_suffix');
$pageDesc = $pageDesc ?? t('meta.home_desc');
$activeNav = $activeNav ?? '';
$bodyClass = $bodyClass ?? '';
?>
<!DOCTYPE html>
<html lang="<?= h($lang) ?>" class="no-js">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($pageTitle) ?></title>
<meta name="description" content="<?= h($pageDesc) ?>">
<meta property="og:title" content="<?= h($pageTitle) ?>">
<meta property="og:description" content="<?= h($pageDesc) ?>">
<?php
$canonical = $canonical ?? canonical_url();
$altLangs = $altLangs ?? array_keys(LANGS); // jazyky, v ktorých stránka skutočne existuje
// obrázok pre zdieľanie: vlastný pre stránku a jazyk, inak fotka stránky, inak spoločný
$ogFile = '/assets/img/og/' . $lang . '/' . og_key() . '.jpg';
if (empty($noindex) && is_file(SITE_ROOT . $ogFile)) {
    $ogImg = site_url(asset($ogFile));
    $ogSized = true;
} else {
    $ogImg = $ogImage ?? '/assets/img/og-clicki.jpg';
    $ogSized = $ogImg === '/assets/img/og-clicki.jpg';
    if (!preg_match('#^https?://#', $ogImg)) { $ogImg = site_url($ogImg); }
}
?>
<link rel="canonical" href="<?= h($canonical) ?>">
<?php if (empty($noindex) && count($altLangs) > 1): foreach ($altLangs as $alt): ?>
<link rel="alternate" hreflang="<?= h($alt) ?>" href="<?= h(canonical_url($alt)) ?>">
<?php endforeach; ?>
<link rel="alternate" hreflang="x-default" href="<?= h(canonical_url(in_array('en', $altLangs, true) ? 'en' : 'sk')) ?>">
<?php endif; ?>
<?php if (!empty($noindex)): ?><meta name="robots" content="noindex, follow">
<?php else: ?><meta name="robots" content="index, follow, max-image-preview:large"><?php endif; ?>

<meta property="og:type" content="<?= h($ogType ?? 'website') ?>">
<meta property="og:url" content="<?= h($canonical) ?>">
<meta property="og:site_name" content="Clicki">
<meta property="og:locale" content="<?= h(LANGS[$lang]['locale']) ?>">
<meta property="og:image" content="<?= h($ogImg) ?>">
<?php if ($ogSized): ?><meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<?php endif; ?><meta property="og:image:alt" content="<?= h($pageTitle) ?>">
<?php foreach ($altLangs as $alt): if ($alt !== $lang): ?><meta property="og:locale:alternate" content="<?= h(LANGS[$alt]['locale']) ?>">
<?php endif; endforeach; ?>
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= h($pageTitle) ?>">
<meta name="twitter:description" content="<?= h($pageDesc) ?>">
<meta name="twitter:image" content="<?= h($ogImg) ?>">
<script type="application/ld+json"><?= json_encode([
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => ['Organization', 'ProfessionalService'],
            '@id' => site_url('/#organization'),
            'image' => site_url('/assets/img/og-clicki.jpg'),
            'priceRange' => '€€',
            'address' => ['@type' => 'PostalAddress', 'addressCountry' => 'SK'],
            'knowsLanguage' => array_keys(LANGS),
            'knowsAbout' => array_values(array_map(fn($svc) => $svc['title'], td('services'))),
            'name' => 'Clicki',
            'url' => site_url('/'),
            'logo' => site_url('/assets/img/clicki_logo_white.png'),
            'email' => ADMIN_EMAIL,
            'telephone' => CONTACT_PHONE,
            'contactPoint' => [['@type' => 'ContactPoint', 'telephone' => CONTACT_PHONE, 'contactType' => 'customer service', 'availableLanguage' => array_keys(LANGS)]],
            'areaServed' => ['SK', 'CZ', 'AT', 'EU'],
            'description' => t('meta.home_desc'),
        ],
        [
            '@type' => 'WebSite',
            '@id' => site_url('/#website'),
            'url' => site_url(lang_path('/')),
            'name' => 'Clicki',
            'inLanguage' => $lang,
            'publisher' => ['@id' => site_url('/#organization')],
        ],
    ],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?></script>
<?php if (!empty($headExtra)) echo $headExtra; ?>
<?php
// omrvinky pre vyhľadávače (vstupné stránky ich majú vlastné)
$crumbParents = ['/projekt' => ['/portfolio', 'nav.portfolio'], '/clanok' => ['/blog', 'nav.blog']];
if (empty($noindex) && request_path() !== '/' && !str_contains($headExtra ?? '', 'BreadcrumbList')):
    $crumbs = [['Clicki', site_url(lang_path('/'))]];
    if (isset($crumbParents[request_path()])) $crumbs[] = [t($crumbParents[request_path()][1]), site_url(lang_path($crumbParents[request_path()][0]))];
    $crumbs[] = [trim(preg_split('/ [|—] /u', $pageTitle)[0]), $canonical];
?>
<script type="application/ld+json"><?= json_encode(['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => array_map(fn($c, $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $c[0], 'item' => $c[1]], $crumbs, array_keys($crumbs))], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?></script>
<?php endif; ?>
<meta name="theme-color" content="#0B0B0D">
<link rel="icon" href="<?= asset('/favicon.ico') ?>" sizes="any">
<link rel="icon" type="image/png" sizes="32x32" href="<?= asset('/assets/img/favicon-32.png') ?>">
<link rel="icon" type="image/png" sizes="192x192" href="<?= asset('/assets/img/favicon-192.png') ?>">
<link rel="apple-touch-icon" href="<?= asset('/assets/img/apple-touch-icon.png') ?>">

<?php if (empty($heroHasVideo) && is_file(SITE_ROOT . '/assets/video/services.mp4')): ?>
<link rel="prefetch" href="/assets/video/services.mp4" as="video" type="video/mp4">
<?php endif; ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" media="print" onload="this.media='all'">
<noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap"></noscript>

<?php if (is_file(SITE_ROOT . '/assets/dist/site.min.css')): ?>
<link rel="stylesheet" href="<?= asset('/assets/dist/site.min.css') ?>">
<?php else: foreach (['tokens', 'base', 'components', 'animations', 'pages', 'fx', 'modern'] as $cssName): ?>
<link rel="stylesheet" href="<?= asset('/assets/css/' . $cssName . '.css') ?>">
<?php endforeach; endif; ?>
</head>
<body class="<?= h($bodyClass) ?>">
<div class="scroll-progress" aria-hidden="true"><span></span></div>
<a href="#main" class="skip-link"><?= h(t('a11y.skip')) ?></a>

<?php
/** Riadok hlavnej položky s podmenu: odkaz + tlačidlo na rozbalenie. */
$navHead = function (string $key, string $href, string $label) use ($activeNav): void { ?>
          <a class="main-nav__link<?= $activeNav === $key ? ' is-active' : '' ?>" href="<?= h($href) ?>" data-sub-link><?= h($label) ?></a>
          <button type="button" class="sub-toggle" aria-expanded="false" aria-controls="sub-<?= h($key) ?>" aria-label="<?= h(sprintf(t('nav.submenu'), $label)) ?>"><?= icon('chevron-down') ?></button>
<?php };
?>
<header class="site-header">
  <div class="container site-header__inner">
    <a href="/" class="brand" aria-label="<?= h(t('a11y.home')) ?>">
      <img src="/assets/img/clicki_logo_white.png" alt="Clicki">
    </a>

    <nav class="main-nav" id="main-nav" aria-label="<?= h(t('nav.menu')) ?>">
      <ul class="main-nav__list">
        <li class="nav-item nav-item--home"><a class="main-nav__link<?= $activeNav === 'home' ? ' is-active' : '' ?>" href="/"><?= h(t('nav.home')) ?></a></li>

        <li class="nav-item nav-item--sub">
          <?php $navHead('services', '/sluzby', t('nav.services')); ?>
          <div class="sub" id="sub-services">
            <ul class="sub__panel">
              <?php foreach (td('services') as $navSlug => $navSvc): ?>
              <li><a class="sub__item" href="/sluzby#<?= h($navSlug) ?>"><?= h($navSvc['title']) ?></a></li>
              <?php endforeach; ?>
              <li class="sub__all"><a class="sub__item" href="/sluzby"><?= h(t('home.services.link')) ?></a></li>
            </ul>
          </div>
        </li>

        <li class="nav-item"><a class="main-nav__link<?= $activeNav === 'portfolio' ? ' is-active' : '' ?>" href="/portfolio"><?= h(t('nav.portfolio')) ?></a></li>

        <li class="nav-item nav-item--sub">
          <?php $navHead('about', '/o-nas', t('nav.about')); ?>
          <div class="sub" id="sub-about">
            <ul class="sub__panel">
              <li><a class="sub__item" href="/o-nas"><?= h(t('nav.about')) ?></a></li>
              <li><a class="sub__item" href="/blog"><?= h(t('nav.blog')) ?></a></li>
              <li><a class="sub__item" href="/konzultacia"><?= h(t('nav.book')) ?></a></li>
            </ul>
          </div>
        </li>

        <li class="nav-item"><a class="main-nav__link<?= $activeNav === 'contact' ? ' is-active' : '' ?>" href="/kontakt"><?= h(t('nav.contact')) ?></a></li>
      </ul>

      <div class="main-nav__extra">
        <div class="lang-seg" aria-label="<?= h(t('a11y.lang')) ?>">
          <?php foreach (LANGS as $code => $info): ?>
          <a href="<?= h(lang_url($code)) ?>" hreflang="<?= h($code) ?>" lang="<?= h($code) ?>"<?= $lang === $code ? ' class="is-active" aria-current="true"' : '' ?>><?= h($info['name']) ?></a>
          <?php endforeach; ?>
        </div>
        <div class="ask ask--drawer">
          <p class="ask__title"><?= h(t('nav.ask_title')) ?></p>
          <?php require __DIR__ . '/ask-list.php'; ?>
        </div>
        <div class="main-nav__contacts">
          <a href="tel:<?= h(CONTACT_PHONE) ?>"><?= icon('phone') ?> <?= h(CONTACT_PHONE_DISPLAY) ?></a>
          <a href="https://wa.me/<?= h(CONTACT_WHATSAPP) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> WhatsApp</a>
          <a href="mailto:<?= h(ADMIN_EMAIL) ?>"><?= icon('mail') ?> <?= h(ADMIN_EMAIL) ?></a>
        </div>
      </div>
    </nav>

    <div class="header-actions">
      <button type="button" class="cmdk-trigger" data-cmdk-open aria-label="<?= h(t('cmdk.open')) ?> (Ctrl + K)" title="<?= h(t('cmdk.open')) ?> (Ctrl + K)" aria-haspopup="dialog">
        <?= icon('search') ?>
      </button>
      <div class="lang-menu nav-item--sub">
        <button type="button" class="lang-menu__btn sub-toggle" aria-expanded="false" aria-controls="sub-lang" aria-label="<?= h(t('a11y.lang') . ': ' . LANGS[$lang]['name']) ?>"><?= h(LANGS[$lang]['label']) ?> <?= icon('chevron-down') ?></button>
        <div class="sub sub--lang" id="sub-lang">
          <ul class="sub__panel">
            <?php foreach (LANGS as $code => $info): ?>
            <li><a href="<?= h(lang_url($code)) ?>" hreflang="<?= h($code) ?>" lang="<?= h($code) ?>"<?= $lang === $code ? ' class="is-active" aria-current="true"' : '' ?>><?= h($info['name']) ?><?= $lang === $code ? icon('check') : '' ?></a></li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>
      <div class="cta-menu nav-item--sub">
        <button type="button" class="btn btn--primary btn--sm cta-menu__btn sub-toggle" aria-expanded="false" aria-controls="sub-ask"><?= h(t('nav.ask')) ?> <?= icon('chevron-down') ?></button>
        <div class="sub sub--ask" id="sub-ask">
          <div class="sub__panel ask">
            <p class="ask__title"><?= h(t('nav.ask_title')) ?></p>
            <?php require __DIR__ . '/ask-list.php'; ?>
          </div>
        </div>
      </div>
      <button class="nav-toggle" id="nav-toggle" type="button" aria-expanded="false" aria-controls="main-nav" aria-label="<?= h(t('nav.menu')) ?>">
        <span></span><span></span>
      </button>
    </div>
  </div>
</header>

<main id="main">
