<?php
/**
 * Posúvajúci sa pás klientov (dva rady proti sebe).
 * Logo: súbor v assets/img/clients/ s názvom podľa klienta, napr. orvex-mt.svg, hotel-hradok.png
 * (ideálne SVG alebo PNG s priehľadným pozadím — na webe sa zobrazí jednofarebne).
 * Klient bez súboru sa ukáže ako názov. Súbory, ktoré nepatria žiadnemu projektu, sa pridajú na koniec.
 */
$logos = $sizes = [];
foreach (glob(SITE_ROOT . '/assets/img/clients/*.{svg,png,webp,SVG,PNG,WEBP}', GLOB_BRACE) ?: [] as $file) {
    $logos[slugify(pathinfo($file, PATHINFO_FILENAME))] = '/assets/img/clients/' . basename($file);
    $sizes[asset('/assets/img/clients/' . basename($file))] = @getimagesize($file)[3] ?? ''; // width/height, aby pás pri načítaní neposkakoval
}
$clients = [];
foreach (get_projects('web') as $p) {
    $name = trim(preg_replace('/[\s,]+(spol\.\s*)?(s\.?\s?r\.\s?o\.|a\.\s?s\.)$/iu', '', $p['client']));
    if ($name !== '') {
        $key = slugify($name);
        $clients[$key] = ['name' => $name, 'logo' => isset($logos[$key]) ? asset($logos[$key]) : null];
    }
}
foreach ($logos as $key => $path) {
    $clients[$key] ??= ['name' => ucwords(str_replace('-', ' ', $key)), 'logo' => asset($path)];
}
$clients = array_values($clients);
if (!$clients) {
    return;
}
$half = (int)ceil(count($clients) / 2);
// druhý rad začína od polovice, aby nad sebou nebolo to isté
$rows = [$clients, array_merge(array_slice($clients, $half), array_slice($clients, 0, $half))];
// skupina musí byť širšia než obrazovka, inak by v slučke vznikla medzera
$repeat = max(1, (int)ceil(12 / count($clients)));
?>
<section class="clients" aria-label="<?= h(t('about.clients.eyebrow')) ?>">
  <p class="clients__title"><?= h(t('about.clients.eyebrow')) ?></p>
  <?php foreach ($rows as $r => $row): ?>
  <div class="clients__row<?= $r ? ' clients__row--reverse' : '' ?>"<?= $r ? ' aria-hidden="true"' : '' ?>>
    <div class="clients__track" style="--clients-time: <?= count($row) * $repeat * 4 ?>s">
      <?php for ($g = 0; $g < 2; $g++): ?>
      <ul class="clients__group"<?= $g ? ' aria-hidden="true"' : '' ?>>
        <?php for ($i = 0; $i < $repeat; $i++): foreach ($row as $c): ?>
        <li<?= $i ? ' class="is-copy" aria-hidden="true"' : '' ?>><?php if ($c['logo']): ?><img src="<?= h($c['logo']) ?>" alt="<?= h($c['name']) ?>" <?= $sizes[$c['logo']] ?? '' ?> decoding="async"><?php else: ?><span><?= h($c['name']) ?></span><?php endif; ?></li>
        <?php endforeach; endfor; ?>
      </ul>
      <?php endfor; ?>
    </div>
  </div>
  <?php endforeach; ?>
</section>
