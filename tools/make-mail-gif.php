<?php
/** Animovaný banner do e-mailov: znak sa skladá z guličiek. Spustenie: php tools/make-mail-gif.php */
chdir(dirname(__DIR__));
$W = 600; $H = 230; $S = 2;
$mark = imagecreatefrompng('assets/img/clicki-mark.png');
$mh = 196; $mw = (int)round($mh * imagesx($mark) / imagesy($mark));
$probe = imagecreatetruecolor($mw, $mh); imagealphablending($probe, false);
imagecopyresampled($probe, $mark, 0, 0, 0, 0, $mw, $mh, imagesx($mark), imagesy($mark));
// L a i spája dole tenký oblúk: rovnako ako na webe ho pred rozložením na guličky zhrubíme smerom hore,
// inak by medzi písmenami ostala medzera
$step = 6.4;
$ink = static function (float $x, float $y) use ($probe, $mw, $mh, $step): bool {
    for ($up = 0; $up <= $step; $up++) {
        foreach ([0, -1, 1] as $dx) {
            $px = (int)($x + $dx); $py = (int)($y + $up);
            if ($px >= 0 && $px < $mw && $py >= 0 && $py < $mh && ((imagecolorat($probe, $px, $py) >> 24) & 127) <= 70) return true;
        }
    }
    return false;
};
mt_srand(7);
$dots = [];
for ($y = fmod($mh - $step / 2, $step); $y < $mh; $y += $step) for ($x = $step / 2; $x < $mw; $x += $step) { // rady od účiaria
    if (!$ink($x, $y)) continue;
    $hx = ($W - $mw) / 2 + $x; $hy = ($H - $mh) / 2 + $y;
    $a = mt_rand(0, 628) / 100; $r = mt_rand(70, 300);
    $dots[] = [$hx, $hy, $W / 2 + cos($a) * $r * 1.35, $H / 2 + sin($a) * $r * 0.5, mt_rand(0, 100) / 400];
}
// drobné body v pozadí, ktoré pomaly plávajú
$stars = [];
for ($i = 0; $i < 46; $i++) $stars[] = [mt_rand(0, $W), mt_rand(0, $H), mt_rand(1, 2), mt_rand(0, 628) / 100];

$ease = static fn(float $t): float => $t < .5 ? 4 * $t ** 3 : 1 - (-2 * $t + 2) ** 3 / 2;
function frame(array $dots, array $stars, float $scatter, float $phase, int $W, int $H, int $S, callable $ease): GdImage
{
    $big = imagecreatetruecolor($W * $S, $H * $S);
    imagefill($big, 0, 0, imagecolorallocate($big, 17, 17, 20));
    $star = imagecolorallocate($big, 60, 60, 68);
    foreach ($stars as [$x, $y, $r, $o]) imagefilledellipse($big, (int)(($x + sin($phase + $o) * 7) * $S), (int)(($y + cos($phase + $o) * 5) * $S), $r * 2 * $S, $r * 2 * $S, $star);
    $pink = imagecolorallocate($big, 244, 49, 130); $light = imagecolorallocate($big, 255, 150, 195);
    foreach ($dots as [$hx, $hy, $sx, $sy, $delay]) {
        $t = $ease(max(0, min(1, ($scatter - $delay) / (1 - 0.25))));
        $x = $hx + ($sx - $hx) * $t; $y = $hy + ($sy - $hy) * $t;
        imagefilledellipse($big, (int)($x * $S), (int)($y * $S), (int)((5.4 - $t * 2) * $S), (int)((5.4 - $t * 2) * $S), $t > 0.55 ? $light : $pink);
    }
    $out = imagecreatetruecolor($W, $H);
    imagecopyresampled($out, $big, 0, 0, 0, 0, $W, $H, $W * $S, $H * $S);
    imagetruecolortopalette($out, false, 16);
    return $out;
}

// [rozsypanie 0..1, trvanie v stotinách] — prvá snímka je hotové logo (Outlook ukáže len ju)
$plan = [[0, 220]];
for ($i = 1; $i <= 16; $i++) $plan[] = [$i / 16, 6];
$plan[] = [1, 30];
for ($i = 15; $i >= 1; $i--) $plan[] = [$i / 16, 6];
$plan[] = [0, 120];

$gif = ''; $n = count($plan);
foreach ($plan as $i => [$scatter, $delay]) {
    ob_start(); imagegif(frame($dots, $stars, $scatter, $i / $n * 6.2832, $W, $H, $S, $ease)); $f = ob_get_clean();
    $packed = ord($f[10]); $size = 2 << ($packed & 7); $table = substr($f, 13, $size * 3); $p = 13 + $size * 3;
    while ($f[$p] === '!') { $p += 2; while (($len = ord($f[$p])) > 0) $p += $len + 1; $p++; } // rozšírenia preskočiť
    $descriptor = substr($f, $p, 9); $data = substr($f, $p + 10, -1);
    if ($i === 0) $gif = 'GIF89a' . pack('vv', $W, $H) . "\x00\x00\x00" . "!\xFF\x0BNETSCAPE2.0\x03\x01\x00\x00\x00";
    $gif .= "!\xF9\x04\x04" . pack('v', $delay) . "\x00\x00" . $descriptor . chr(0x80 | ($packed & 7)) . $table . $data;
}
if (!is_dir('assets/img/mail')) mkdir('assets/img/mail', 0755, true);
file_put_contents('assets/img/mail/banner.gif', $gif . ';');
// menšie logo do hlavičky e-mailu
$logo = imagecreatefrompng('assets/img/clicki_logo_white.png');
$lw = 260; $lh = (int)round($lw * imagesy($logo) / imagesx($logo));
$small = imagecreatetruecolor($lw, $lh); imagealphablending($small, false); imagesavealpha($small, true);
imagecopyresampled($small, $logo, 0, 0, 0, 0, $lw, $lh, imagesx($logo), imagesy($logo));
imagepng($small, 'assets/img/mail/logo.png', 9);
echo "banner " . round(filesize('assets/img/mail/banner.gif') / 1024) . " kB, $n snímok, " . count($dots) . " guličiek, logo {$lw}x{$lh}\n";
