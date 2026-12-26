<?php
require_once __DIR__ . '/inc/functions.php';

$pageTitle = t('meta.portfolio_title');
$pageDesc = t('meta.portfolio_desc');
$activeNav = 'portfolio';

$categories = get_categories();
$activeCategory = isset($_GET['kategoria']) ? (string)$_GET['kategoria'] : 'all';
$validSlugs = array_column($categories, 'slug');
if ($activeCategory !== 'all' && !in_array($activeCategory, $validSlugs, true)) {
    $activeCategory = 'all';
}
$projects = get_projects();
// vo filtri ukáž len kategórie, ktoré majú aspoň jeden projekt
$usedSlugs = array_column($projects, 'category_slug');
$filterCategories = array_filter($categories, fn($c) => in_array($c['slug'], $usedSlugs, true));

require __DIR__ . '/templates/header.php';
?>

<?php
$hero = ['eyebrow' => t('portfolio.hero.eyebrow'), 'title' => h(t('portfolio.hero.title')), 'lead' => t('portfolio.hero.subtitle'),
    'shapes' => ['web' => t('hero.morph.web'), 'photo' => t('hero.morph.photo'), 'cart' => 'E-shop', 'logo' => 'Clicki']];
require __DIR__ . '/templates/sub-hero.php';
?>

<?php
$groups = [];
foreach ($projects as $p) {
    $groups[$p['category_slug'] === 'foto' ? 'foto' : $p['category_slug']][] = $p;
}
$hiddenCat = fn(string $slug): string => ($activeCategory !== 'all' && $slug !== $activeCategory) ? ' hidden' : '';
?>
<div class="archive">
  <div class="container">
    <div class="works__filter" data-filter-bar>
      <button type="button" class="filter-btn<?= $activeCategory === 'all' ? ' is-active' : '' ?>" data-filter="all"><?= h(t('portfolio.filter.all')) ?> <sup><?= count($projects) ?></sup></button>
      <?php foreach ($filterCategories as $cat): ?>
      <button type="button" class="filter-btn<?= $activeCategory === $cat['slug'] ? ' is-active' : '' ?>" data-filter="<?= h($cat['slug']) ?>"><?= h(field($cat, 'name')) ?> <sup><?= count($groups[$cat['slug']] ?? []) ?></sup></button>
      <?php endforeach; ?>
    </div>
  </div>

  <div data-project-grid>
    <?php foreach ($filterCategories as $cat): if ($cat['slug'] === 'foto') continue; ?>
    <div class="container works__group" data-work-group<?= $hiddenCat($cat['slug']) ?>>
      <h2 class="archive__title"><?= h(field($cat, 'name')) ?></h2>
      <div class="cases">
        <?php $total = count($groups[$cat['slug']]);
        foreach ($groups[$cat['slug']] as $i => $p) {
            $no = $i + 1;
            require __DIR__ . '/templates/case-panel.php';
        } ?>
      </div>
      <?php if ($total > 6): // na mobile sa najprv ukáže prvých šesť (portfolio.js) ?>
      <button type="button" class="btn btn--primary btn--block cases-more" data-more><?= h(t('portfolio.more')) ?> (<?= $total - 6 ?>)</button>
      <?php endif; ?>
    </div>
    <?php endforeach; ?>

    <div class="archive__clients" data-drift>
      <?php require __DIR__ . '/templates/clients.php'; ?>
    </div>

    <?php foreach ($filterCategories as $cat): if ($cat['slug'] !== 'foto') continue; ?>
    <div class="container works__group" data-work-group<?= $hiddenCat('foto') ?>>
      <h2 class="archive__title"><?= h(field($cat, 'name')) ?></h2>
      <div class="shots" data-drift>
        <?php for ($col = 0; $col < 3; $col++): ?>
        <div class="shots__col">
          <?php foreach ($groups['foto'] as $i => $p): if ($i % 3 !== $col) continue; ?>
          <a href="/projekt?slug=<?= urlencode($p['slug']) ?>" class="shot" data-category="foto">
            <img src="<?= h(thumb(cover_image($p), 960)) ?>" alt="<?= h(field($p, 'title')) ?>" loading="lazy" decoding="async">
            <span class="shot__cap"><strong><?= h(field($p, 'title')) ?></strong><small><?= h($p['client']) ?></small></span>
          </a>
          <?php endforeach; ?>
        </div>
        <?php endfor; ?>
      </div>
    </div>
    <?php endforeach; ?>

    <p data-empty-msg style="display:none;text-align:center;color:var(--text-faint);padding-block:2rem;"><?= h(t('portfolio.empty')) ?></p>
  </div>
</div>

<?php require __DIR__ . '/templates/topics.php'; ?>

<?php $ctaTitle = t('portfolio.cta_title'); require __DIR__ . '/templates/cta-band.php'; ?>

<?php $extraScripts = [asset('/assets/js/portfolio.js'), asset('/assets/js/archive.js')]; ?>
<?php require __DIR__ . '/templates/footer.php'; ?>
