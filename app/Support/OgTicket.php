<?php

namespace App\Support;

/**
 * صورة التذكرة اللي تطلع لما ينرسل الرابط (og:image) — مرسومة بـ GD بستايل بكسل
 */
class OgTicket
{
    public static function png(): string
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
        self::gradient($im, $wx0, $wy0, $wx1, $wy1, [[36, 22, 86], [74, 42, 140], [27, 17, 64]], true);
        for ($k = 0; $k < 4; $k++) imagerectangle($im, $wx0 - $k, $wy0 - $k, $wx1 + $k, $wy1 + $k, $c($k < 2 ? '#fff6c4' : '#e7c98f'));
        foreach ([[170, 200], [700, 230], [240, 400], [640, 410], [580, 185]] as [$sx, $sy]) self::spark($im, $sx, $sy, $c('#ffe27a'));
        $mello = @imagecreatefrompng(public_path('images/mello.png'));
        if ($mello) {
            $mw = imagesx($mello) * 4; $mh = imagesy($mello) * 4;
            imagecopyresized($im, $mello, (int) (($wx0 + $wx1 - $mw) / 2), $wy0 + 22, 0, 0, $mw, $mh, imagesx($mello), imagesy($mello));
        }
        self::text($im, 'FLY TO SPACE - MELLO', (int) (($wx0 + $wx1) / 2), $wy1 - 34, 2, $c('#ffd1ec'), true);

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
        self::text($im, 'LAMIA', $cx, $sy0 + 222, 3, $c('#ffd6ea'), true, $c('#1c1727'));
        self::text($im, 'ALRASHEDI', $cx, $sy0 + 270, 3, $c('#ffd6ea'), true, $c('#1c1727'));

        ob_start();
        imagepng($im, null, 9);
        $png = ob_get_clean();
        imagedestroy($im);

        return $png;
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
