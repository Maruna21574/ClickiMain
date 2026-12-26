<?php
/**
 * Prenesie webové projekty (texty + obrázky) do databázy na serveri.
 * Spustenie z koreňa webu: php deploy/import-portfolio.php
 * Správy, blog, fotografické projekty ani administrátori sa nemenia. Dá sa spustiť opakovane.
 */
if (PHP_SAPI !== 'cli') {
    exit;
}
require __DIR__ . '/../inc/db.php';

$db = db(); // spustí aj úpravy schémy
$items = json_decode((string)file_get_contents(__DIR__ . '/portfolio/projects.json'), true) ?: exit("Chýba projects.json\n");
$category = (int)$db->query("SELECT id FROM categories WHERE slug = 'web'")->fetchColumn() ?: exit("Chýba kategória web\n");
$before = (int)$db->query('SELECT COUNT(*) FROM messages')->fetchColumn();
$dir = __DIR__ . '/../uploads/projects';
if (!is_dir($dir)) {
    mkdir($dir, 0755, true);
}

$db->beginTransaction();
foreach ($items as $item) {
    $images = $item['images'];
    $row = $item['project'];
    foreach (array_merge([$row['cover_image']], $images) as $path) {
        copy(__DIR__ . '/portfolio/' . basename($path), $dir . '/' . basename($path)) or exit("Nepodarilo sa skopírovať $path\n");
    }
    $find = $db->prepare('SELECT id FROM projects WHERE slug = ?');
    $find->execute([$row['slug']]);
    $id = (int)$find->fetchColumn();
    $row['category_id'] = $category;
    $cols = array_keys($row);
    if ($id) {
        $db->prepare('UPDATE projects SET ' . implode(', ', array_map(fn($c) => "$c = ?", $cols)) . ' WHERE id = ?')
            ->execute([...array_values($row), $id]);
        echo "aktualizovaný: {$row['slug']}\n";
    } else {
        $db->prepare('INSERT INTO projects (' . implode(', ', $cols) . ') VALUES (' . implode(', ', array_fill(0, count($cols), '?')) . ')')
            ->execute(array_values($row));
        $id = (int)$db->lastInsertId();
        echo "nový:          {$row['slug']}\n";
    }
    $db->prepare('DELETE FROM project_images WHERE project_id = ?')->execute([$id]);
    $insert = $db->prepare('INSERT INTO project_images (project_id, image_path, sort_order) VALUES (?, ?, ?)');
    foreach ($images as $i => $path) {
        $insert->execute([$id, $path, $i]);
    }
}
$db->commit();

$slugs = array_column(array_column($items, 'project'), 'slug');
foreach ($db->query("SELECT slug FROM projects WHERE category_id = $category") as $r) {
    if (!in_array($r['slug'], $slugs, true)) {
        echo "POZOR, na serveri je navyše: {$r['slug']}\n";
    }
}
foreach (['projects', 'posts'] as $table) {
    foreach ($db->query("SELECT * FROM $table", PDO::FETCH_ASSOC) as $r) {
        if (stripos(implode(' ', $r), 'tiktok') !== false) {
            echo "POZOR, TikTok v $table: {$r['slug']}\n";
        }
    }
}
echo 'Hotovo. Webových projektov: ', $db->query("SELECT COUNT(*) FROM projects WHERE category_id = $category")->fetchColumn(),
    ', správy pred/po: ', $before, '/', $db->query('SELECT COUNT(*) FROM messages')->fetchColumn(), "\n";
