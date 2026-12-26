<?php
/** Favicon a čistý ružový znak (priehľadné pozadie) zo zdrojového loga. Spustenie: php tools/make-icons.php */
chdir(dirname(__DIR__));
$src = imagecreatefrompng('assets/img/favicon_clicki.png');
$w = imagesx($src); $hh = imagesy($src);
// priehľadnosť podľa toho, nakoľko je bod ružový (zdroj má čierne pozadie)
$mark = imagecreatetruecolor($w, $hh);
imagealphablending($mark, false); imagesavealpha($mark, true);
$minX = $w; $minY = $hh; $maxX = 0; $maxY = 0;
for ($y = 0; $y < $hh; $y++) for ($x = 0; $x < $w; $x++) {
    $c = imagecolorsforindex($src, imagecolorat($src, $x, $y));
    $a = max(0, min(1, ($c['red'] - 8) / 230)) * (1 - $c['alpha'] / 127);
    imagesetpixel($mark, $x, $y, imagecolorallocatealpha($mark, 244, 49, 130, (int)round(127 - 127 * $a)));
    if ($a > 0.5) { $minX = min($minX, $x); $minY = min($minY, $y); $maxX = max($maxX, $x); $maxY = max($maxY, $y); }
}
$mark = imagecrop($mark, ['x' => $minX, 'y' => $minY, 'width' => $maxX - $minX + 1, 'height' => $maxY - $minY + 1]);
imagesavealpha($mark, true);
imagepng($mark, 'assets/img/clicki-mark.png', 9);

/** Ikona: tmavý zaoblený štvorec a v ňom menší ružový znak. $fill = výška znaku voči ikone. */
function icon_png(GdImage $mark, int $size, float $fill, bool $round): GdImage
{
    $s = $size * 4;
    $big = imagecreatetruecolor($s, $s);
    imagealphablending($big, false); imagesavealpha($big, true);
    imagefill($big, 0, 0, imagecolorallocatealpha($big, 11, 11, 13, 127));
    $bg = imagecolorallocate($big, 11, 11, 13);
    $r = $round ? (int)($s * 0.22) : 0;
    imagefilledrectangle($big, $r, 0, $s - 1 - $r, $s - 1, $bg);
    imagefilledrectangle($big, 0, $r, $s - 1, $s - 1 - $r, $bg);
    if ($r) foreach ([[$r, $r], [$s - 1 - $r, $r], [$r, $s - 1 - $r], [$s - 1 - $r, $s - 1 - $r]] as [$cx, $cy]) imagefilledellipse($big, $cx, $cy, $r * 2, $r * 2, $bg);
    $mh = (int)($s * $fill); $mw = (int)($mh * imagesx($mark) / imagesy($mark));
    imagealphablending($big, true);
    imagecopyresampled($big, $mark, (int)(($s - $mw) / 2), (int)(($s - $mh) / 2), 0, 0, $mw, $mh, imagesx($mark), imagesy($mark));
    $out = imagecreatetruecolor($size, $size);
    imagealphablending($out, false); imagesavealpha($out, true);
    imagecopyresampled($out, $big, 0, 0, 0, 0, $size, $size, $s, $s);
    return $out;
}

imagepng(icon_png($mark, 512, 0.50, true), 'assets/img/favicon-512.png', 9);
imagepng(icon_png($mark, 192, 0.50, true), 'assets/img/favicon-192.png', 9);
imagepng(icon_png($mark, 32, 0.62, true), 'assets/img/favicon-32.png', 9);
imagepng(icon_png($mark, 180, 0.50, false), 'assets/img/apple-touch-icon.png', 9);
// favicon.ico s PNG vnútri (16 a 32 px)
$entries = [];
foreach ([16, 32] as $size) { ob_start(); imagepng(icon_png($mark, $size, 0.64, true)); $entries[$size] = ob_get_clean(); }
$offset = 6 + 16 * count($entries); $dir = ''; $data = '';
foreach ($entries as $size => $png) { $dir .= pack('CCCCvvVV', $size, $size, 0, 0, 1, 32, strlen($png), $offset); $offset += strlen($png); $data .= $png; }
file_put_contents('favicon.ico', pack('vvv', 0, 1, count($entries)) . $dir . $data);
echo "hotovo: znak " . imagesx($mark) . "x" . imagesy($mark) . "\n";
