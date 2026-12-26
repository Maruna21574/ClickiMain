<?php
require_once __DIR__ . '/inc/functions.php';

$pageTitle = t('meta.blog_title');
$pageDesc = t('meta.blog_desc');
$activeNav = '';

$posts = get_posts();

require __DIR__ . '/templates/header.php';
?>

<?php
$hero = ['eyebrow' => t('blog.hero.eyebrow'), 'title' => h(t('blog.hero.title')), 'lead' => t('blog.hero.subtitle'),
    'shapes' => ['doc' => 'Blog', 'seo' => 'SEO', 'web' => t('hero.morph.web'), 'photo' => t('hero.morph.photo')]];
require __DIR__ . '/templates/sub-hero.php';
?>

<section class="section section--tight">
  <div class="container">
    <?php if ($posts): ?>
    <div class="grid post-grid post-grid--featured">
      <?php foreach ($posts as $post): ?>
      <?php require __DIR__ . '/templates/post-card.php'; ?>
      <?php endforeach; ?>
    </div>
    <?php else: ?>
    <p style="text-align:center;color:var(--text-faint);padding-block:3rem;"><?= h(t('blog.empty')) ?></p>
    <?php endif; ?>
  </div>
</section>

<?php require __DIR__ . '/templates/topics.php'; ?>

<?php require __DIR__ . '/templates/cta-band.php'; ?>
<?php require __DIR__ . '/templates/footer.php'; ?>
