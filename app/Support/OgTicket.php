<?php

namespace App\Support;

/**
 * صورة التذكرة اللي تطلع لما ينرسل الرابط (og:image) — مرسومة بـ GD بستايل بكسل
 */
class OgTicket
{
    public static function png(?string $name = null): string
    {
        $W = 1200; $H = 630;
        $im = imagecreatetruecolor($W, $H);
        imagealphablending($im, true);
        $c = fn ($hex) => imagecolorallocate($im, hexdec(substr($hex, 1, 2)), hexdec(substr($hex, 3, 2)), hexdec(substr($hex, 5, 2)));

        // خلفية الفضاء + نجوم بكسل
        imagefilledrectangle($im, 0, 0, $W, $H, $c('#120d26'));
        mt_srand(7);
        for ($i = 0; $i < 90; $i++) {
            $s = mt_rand(0, 3) ? 3 : 6;
            $x = mt_rand(0, $W); $y = mt_rand(0, $H);
            imagefilledrectangle($im, $x, $y, $x + $s, $y + $s, $c(mt_rand(0, 2) ? '#6d6488' : '#f08ac8'));
        }

        // جسم التذكرة
        [$x0, $y0, $x1, $y1] = [80, 125, 1120, 505];
        self::gradient($im, $x0, $y0, $x1, $y1, [[42, 20, 80], [107, 63, 160], [196, 90, 158]]);
        for ($k = 0; $k < 4; $k++) imagerectangle($im, $x0 + $k, $y0 + $k, $x1 - $k, $y1 - $k, $c('#f08ac8'));
        // الحواف المتموجة
        for ($y = $y0 + 20; $y < $y1 - 10; $y += 32) {
            foreach ([$x0, $x1] as $ex) {
                imagefilledellipse($im, $ex, $y, 26, 26, $c('#120d26'));
                imagesetthickness($im, 4);
                imagearc($im, $ex, $y, 30, 30, 0, 360, $c('#f08ac8'));
                imagesetthickness($im, 1);
                imagefilledellipse($im, $ex, $y, 26, 26, $c('#120d26'));
            }
        }

        // نافذة الفضاء + Mello
        [$wx0, $wy0, $wx1, $wy1] = [125, 160, 770, 470];
        imagefilledrectangle($im, $wx0, $wy0, $wx1, $wy1, $c('#0c000b'));
        for ($k = 0; $k < 4; $k++) imagerectangle($im, $wx0 - $k, $wy0 - $k, $wx1 + $k, $wy1 + $k, $c($k < 2 ? '#fff6c4' : '#e7c98f'));
        mt_srand(11);
        for ($i = 0; $i < 80; $i++) {
            $sx = mt_rand($wx0 + 8, $wx1 - 10); $sy = mt_rand($wy0 + 8, $wy1 - 10);
            $col = $c(mt_rand(0, 2) ? '#e45cc8' : '#ff9be3');
            if (mt_rand(0, 6) === 0) { imagefilledrectangle($im, $sx - 1, $sy - 5, $sx + 1, $sy + 5, $col); imagefilledrectangle($im, $sx - 5, $sy - 1, $sx + 5, $sy + 1, $col); }
            else imagefilledrectangle($im, $sx, $sy, $sx + 2, $sy + 2, $col);
        }
        $ufo = @imagecreatefromgif(public_path('images/mello-ufo.gif'));
        if ($ufo) {
            $uw = 270; $uh = (int) round(imagesy($ufo) * $uw / imagesx($ufo));
            imagecopyresized($im, $ufo, (int) (($wx0 + $wx1 - $uw) / 2), (int) (($wy0 + $wy1 - $uh) / 2), 0, 0, $uw, $uh, imagesx($ufo), imagesy($ufo));
        }

        // خط التخريم
        for ($y = $y0 + 14; $y < $y1 - 14; $y += 16) imagefilledrectangle($im, 800, $y, 802, $y + 8, $c('#f08ac8'));

        // كعب التذكرة
        [$sx0, $sy0, $sx1, $sy1] = [822, 160, 1092, 470];
        imagefilledrectangle($im, $sx0, $sy0, $sx1, $sy1, $c('#2b2440'));
        for ($x = $sx0 + 6; $x < $sx1; $x += 14) imagefilledrectangle($im, $x, $sy0 + 210, $x + 6, $sy1 - 4, $c('#3a3256'));
        for ($k = 0; $k < 3; $k++) imagerectangle($im, $sx0 + $k, $sy0 + $k, $sx1 - $k, $sy1 - $k, $c('#b9a6ff'));
        $logo = @imagecreatefrompng(public_path('images/logo.png'));
        if ($logo) {
            $lw = 220; $lh = (int) round(imagesy($logo) * $lw / imagesx($logo));
            imagecopyresampled($im, $logo, $sx0 + 25, $sy0 + 14, 0, 0, $lw, $lh, imagesx($logo), imagesy($logo));
        }
        $cx = (int) (($sx0 + $sx1) / 2);
        self::text($im, 'TICKET', $cx, $sy0 + 86, 4, $c('#f7a8d8'), true, $c('#1c1727'));
        self::text($im, 'MELLO\'S SPACE', $cx, $sy0 + 158, 2, $c('#b9a6ff'), true);
        [$l1, $l2] = self::nameLines($name);
        $sc = max(strlen($l1), strlen($l2)) <= 9 ? 3 : 2;
        $gap = $sc === 3 ? 48 : 36;
        if ($l2 === '') {
            self::text($im, $l1, $cx, $sy0 + 240, $sc, $c('#ffd6ea'), true, $c('#1c1727'));
        } else {
            self::text($im, $l1, $cx, $sy0 + 222, $sc, $c('#ffd6ea'), true, $c('#1c1727'));
            self::text($im, $l2, $cx, $sy0 + 222 + $gap, $sc, $c('#ffd6ea'), true, $c('#1c1727'));
        }

        ob_start();
        imagepng($im, null, 9);
        $png = ob_get_clean();
        imagedestroy($im);

        return $png;
    }

    /** اسم المسافر على سطرين (الخط المدمج يدعم الحروف اللاتينية فقط) */
    private static function nameLines(?string $name): array
    {
        $name = trim((string) $name);
        if ($name === '') return ['LAMIA', 'ALRASHEDI'];
        if (! preg_match('/^[A-Za-z0-9 .\'-]+$/', $name)) return ['SPACE', 'TRAVELER'];
        $name = strtoupper(preg_replace('/\s+/', ' ', $name));
        if (strlen($name) <= 9) return [$name, ''];
        $words = explode(' ', $name); $l1 = ''; $l2 = '';
        foreach ($words as $w) {
            if ($l2 === '' && strlen(trim($l1 . ' ' . $w)) <= 15) $l1 = trim($l1 . ' ' . $w);
            else $l2 = trim($l2 . ' ' . $w);
        }
        return [substr($l1, 0, 15), substr($l2, 0, 15)];
    }

    /** تدرّج أفقي (أو عمودي) بين عدة ألوان */
    private static function gradient($im, int $x0, int $y0, int $x1, int $y1, array $stops, bool $vertical = false): void
    {
        $len = $vertical ? $y1 - $y0 : $x1 - $x0;
        $seg = count($stops) - 1;
        for ($i = 0; $i <= $len; $i++) {
            $t = $i / max(1, $len) * $seg; $k = min($seg - 1, (int) $t); $f = $t - $k;
            $col = imagecolorallocate($im, ...array_map(fn ($a, $b) => (int) round($a + ($b - $a) * $f), $stops[$k], $stops[$k + 1]));
            $vertical ? imageline($im, $x0, $y0 + $i, $x1, $y0 + $i, $col) : imageline($im, $x0 + $i, $y0, $x0 + $i, $y1, $col);
        }
    }

    /** نجمة بكسل صغيرة */
    private static function spark($im, int $x, int $y, int $col): void
    {
        imagefilledrectangle($im, $x - 3, $y - 12, $x + 3, $y + 12, $col);
        imagefilledrectangle($im, $x - 12, $y - 3, $x + 12, $y + 3, $col);
    }

    /** نص بخط GD المدمج مكبّر بدون تنعيم (شكل بكسل) */
    private static function text($im, string $s, int $x, int $y, int $scale, int $col, bool $center = false, ?int $shadow = null): void
    {
        $f = 5; $w = imagefontwidth($f) * strlen($s); $h = imagefontheight($f);
        $tmp = imagecreatetruecolor($w, $h);
        $key = imagecolorallocate($tmp, 255, 0, 255);
        imagefill($tmp, 0, 0, $key);
        imagecolortransparent($tmp, $key);
        imagestring($tmp, $f, 0, 0, $s, imagecolorallocate($tmp, 255, 255, 255));
        $dx = $center ? (int) ($x - $w * $scale / 2) : $x;
        foreach ($shadow !== null ? [[$scale, $shadow], [0, $col]] : [[0, $col]] as [$off, $color]) {
            for ($py = 0; $py < $h; $py++) {
                for ($px = 0; $px < $w; $px++) {
                    if (imagecolorat($tmp, $px, $py) !== $key) {
                        imagefilledrectangle($im, $dx + $px * $scale + $off, $y + $py * $scale + $off,
                            $dx + ($px + 1) * $scale - 1 + $off, $y + ($py + 1) * $scale - 1 + $off, $color);
                    }
                }
            }
        }
        imagedestroy($tmp);
    }
}
