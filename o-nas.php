<?php
require_once __DIR__ . '/inc/functions.php';

$pageTitle = t('meta.about_title');
$pageDesc = t('meta.about_desc');
$activeNav = 'about';

$services = td('services');
$serviceIcons = [
    'web' => 'code',
    'seo' => 'search',
    'sprava-webu' => 'shield',
    'socialne-siete' => 'share',
    'grafika' => 'palette',
    'foto' => 'camera',
];
// ikony pre položky zo slovníka (poradie zodpovedá poľu values)
$valueIcons = ['star', 'trending-up', 'clock', 'share'];


$valueShape = [array_column(td('values'), 'title')[0] ?? 'Clicki', t('hero.morph.web')];


require __DIR__ . '/templates/header.php';
?>

<?php
$hero = ['eyebrow' => t('about.hero.eyebrow'), 'title' => brand(t('about.hero.title')), 'lead' => t('about.hero.subtitle'),
    'shapes' => ['logo' => 'Clicki', 'heart' => $valueShape[0], 'code' => $valueShape[1], 'photo' => t('hero.morph.photo')],
    'actions' => '<a href="/portfolio" class="btn btn--primary">' . h(t('about.hero.cta_portfolio')) . ' ' . icon('arrow-right') . '</a><a href="/kontakt" class="btn btn--ghost">' . h(t('cta.button')) . ' ' . icon('arrow-right') . '</a>'];
require __DIR__ . '/templates/sub-hero.php';
?>

<section class="section glow">
  <?php require __DIR__ . '/templates/ambient.php'; ?>
  <div class="container">
    <div class="section-head" data-reveal>
      <p class="eyebrow"><?= h(t('about.values.eyebrow')) ?></p>
      <h2><?= h(t('about.values.title')) ?></h2>
    </div>
    <div class="grid principles" data-reveal>
      <?php foreach (td('values') as $i => $v): ?>
      <div class="principle">
        <span class="icon-tile"><?= icon($valueIcons[$i] ?? 'star') ?></span>
        <h3><?= h($v['title']) ?></h3>
        <p><?= h($v['desc']) ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require __DIR__ . '/templates/reviews.php'; ?>

<?php require __DIR__ . '/templates/topics.php'; ?>

<?php require __DIR__ . '/templates/cta-band.php'; ?>

<?php $extraScripts = [asset('/assets/js/reviews.js')]; ?>
<?php require __DIR__ . '/templates/footer.php'; ?>
