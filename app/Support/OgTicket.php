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

        // بدون خلفية: شفاف
        imagesavealpha($im, true);
        imagealphablending($im, false);
        $clear = imagecolorallocatealpha($im, 0, 0, 0, 127);
        imagefilledrectangle($im, 0, 0, $W, $H, $clear);
        imagealphablending($im, true);

        // جسم التذكرة (أزرق مثل الموقع) + لمعة تركوازية
        [$x0, $y0, $x1, $y1] = [40, 100, 1160, 530];
        imagefilledrectangle($im, $x0, $y0, $x1, $y1, $c('#8fb4ff'));
        for ($i = 0; $i < 260; $i++) {
            $a = (int) round(127 - 127 * 0.18 * (1 - $i / 260));
            imageline($im, $x0, $y0 + $i, $x0 + $i, $y0, imagecolorallocatealpha($im, 63, 224, 208, $a));
        }
        // الحواف المقصوصة (نص دوائر)
        imagealphablending($im, false);
        for ($y = $y0 + 17; $y < $y1; $y += 34) {
            imagefilledellipse($im, $x0, $y, 26, 26, $clear);
            imagefilledellipse($im, $x1, $y, 26, 26, $clear);
        }
        imagealphablending($im, true);

        // نافذة الفضاء (إطار ذهبي) + Mello
        [$wx0, $wy0, $wx1, $wy1] = [$x0 + 48, $y0 + 32, 806, $y1 - 32];
        self::roundRect($im, $wx0 - 5, $wy0 - 5, $wx1 + 5, $wy1 + 5, 16, $c('#e7c98f'));
        self::roundRect($im, $wx0 - 3, $wy0 - 3, $wx1 + 3, $wy1 + 3, 14, $c('#fff6c4'));
        self::roundRect($im, $wx0, $wy0, $wx1, $wy1, 12, $c('#0c000b'));
        mt_srand(11);
        for ($i = 0; $i < 90; $i++) {
            $sx = mt_rand($wx0 + 10, $wx1 - 12); $sy = mt_rand($wy0 + 10, $wy1 - 12);
            $col = $c(mt_rand(0, 2) ? '#5a2a5e' : '#e45cc8');
            if (mt_rand(0, 9) === 0) { imagefilledrectangle($im, $sx - 1, $sy - 5, $sx + 1, $sy + 5, $col); imagefilledrectangle($im, $sx - 5, $sy - 1, $sx + 5, $sy + 1, $col); }
            else imagefilledrectangle($im, $sx, $sy, $sx + 2, $sy + 2, $col);
        }
        $ufo = @imagecreatefromgif(public_path('images/mello-ufo.gif'));
        if ($ufo) {
            $uw = 300; $uh = (int) round(imagesy($ufo) * $uw / imagesx($ufo));
            imagecopyresized($im, $ufo, (int) (($wx0 + $wx1 - $uw) / 2), (int) (($wy0 + $wy1 - $uh) / 2) - 10, 0, 0, $uw, $uh, imagesx($ufo), imagesy($ufo));
        }

        // خط التخريم
        for ($y = $y0 + 20; $y < $y1 - 20; $y += 18) imagefilledrectangle($im, 822, $y, 824, $y + 9, $c('#5f7fd0'));

        // كعب التذكرة
        [$sx0, $sy0, $sx1, $sy1] = [842, $y0 + 32, 1118, $y1 - 32];
        imagefilledrectangle($im, $sx0 - 5, $sy0 - 5, $sx1 + 5, $sy1 + 5, $c('#1c1727'));
        imagefilledrectangle($im, $sx0, $sy0, $sx1, $sy1, $c('#2b2440'));
        $split = (int) ($sy0 + ($sy1 - $sy0) * 0.62);
        for ($x = $sx0 + 12; $x < $sx1; $x += 24) imagefilledrectangle($im, $x, $split, $x + 11, $sy1, $c('#3a3256'));
        for ($k = 0; $k < 3; $k++) imagerectangle($im, $sx0 + $k, $sy0 + $k, $sx1 - $k, $sy1 - $k, $c('#b9a6ff'));
        $cx = (int) (($sx0 + $sx1) / 2);

        $logo = @imagecreatefrompng(public_path('images/logo.png'));
        if ($logo) {
            $lw = 236; $lh = (int) round(imagesy($logo) * $lw / imagesx($logo));
            imagecopyresampled($im, $logo, $cx - (int) ($lw / 2), $sy0 + 12, 0, 0, $lw, $lh, imagesx($logo), imagesy($logo));
        }
        self::text($im, 'TICKET', $cx, $sy0 + 84, 4, $c('#f7a8d8'), true, $c('#1c1727'));

        // التاريخ + الوقت + الرقم (مثل الموقع)
        $now = new \DateTime('now', new \DateTimeZone('Asia/Riyadh'));
        $num = str_pad((string) (crc32(mb_strtolower(trim((string) $name))) % 1000000), 6, '0', STR_PAD_LEFT);
        $dx = $cx - 116;
        self::text($im, $now->format('d'), $dx, $sy0 + 150, 4, $c('#b9a6ff'));
        self::text($im, $now->format('m'), $dx, $sy0 + 150 + 62, 4, $c('#b9a6ff'));
        imagefilledrectangle($im, $dx + 78, $sy0 + 150, $dx + 81, $sy0 + 268, $c('#f08ac8'));
        self::text($im, 'time', $dx + 92, $sy0 + 158, 2, $c('#d9ccff'));
        self::text($im, $now->format('h:i A'), $dx + 92, $sy0 + 190, 2, $c('#d9ccff'));
        imagefilledrectangle($im, $dx + 92, $sy0 + 226, $dx + 232, $sy0 + 228, $c('#f08ac8'));
        self::text($im, '#' . $num, $dx + 92, $sy0 + 238, 2, $c('#d9ccff'));

        // نجمة ذهبية (بدون اسم)
        self::star($im, $cx, (int) (($split + $sy1) / 2) + 6, 52, $c);

        // نقص التذكرة بس ونكبّرها لعرض الصورة كامل (الباقي شفاف)
        $tw = $x1 - $x0 + 1; $th = $y1 - $y0 + 1;
        $out = imagecreatetruecolor($W, $H);
        imagesavealpha($out, true);
        imagealphablending($out, false);
        imagefilledrectangle($out, 0, 0, $W, $H, imagecolorallocatealpha($out, 0, 0, 0, 127));
        $nh = (int) round($th * $W / $tw);
        imagecopyresampled($out, $im, 0, (int) (($H - $nh) / 2), $x0, $y0, $W, $nh, $tw, $th);
        imagedestroy($im);

        ob_start();
        imagepng($out, null, 9);
        $png = ob_get_clean();
        imagedestroy($out);

        return $png;
    }

    /** الاسم بخط ثمانية (يدعم العربي) وجنبه نجمة ذهبية */
    private static function nameWithStar($im, ?string $name, int $cx, int $cy, callable $c): void
    {
        $name = trim(preg_replace('/\s+/u', ' ', (string) $name));
        if ($name === '') $name = 'Lamia Alrashedi';
        $name = mb_substr($name, 0, 22);
        $font = public_path('fonts/thmanyah-og.otf');
        $star = 40; $gap = 12; $maxW = 250 - $star - $gap;

        if (function_exists('imagettfbbox') && is_file($font)) {
            $txt = ArabicShaper::visual($name);
            $size = 30;
            do {
                $bb = imagettfbbox($size, 0, $font, $txt);
                $tw = $bb[2] - $bb[0];
            } while ($tw > $maxW && --$size > 14);
            $total = $tw + $gap + $star;
            $tx = (int) ($cx - $total / 2);
            $ty = (int) ($cy + ($size * 0.36));
            imagettftext($im, $size, 0, $tx + 2, $ty + 2, $c('#1c1727'), $font, $txt);
            imagettftext($im, $size, 0, $tx, $ty, $c('#ffd6ea'), $font, $txt);
            self::star($im, $tx + $tw + $gap + (int) ($star / 2), $cy, $star, $c);
        } else {
            [$l1] = self::nameLines($name);
            self::text($im, $l1, $cx, $cy - 16, 2, $c('#ffd6ea'), true, $c('#1c1727'));
        }
    }

    /** نجمة ذهبية خماسية */
    private static function star($im, int $x, int $y, int $d, callable $c): void
    {
        $pts = []; $r1 = $d / 2; $r2 = $r1 * 0.45;
        for ($i = 0; $i < 10; $i++) {
            $r = $i % 2 ? $r2 : $r1; $a = -M_PI / 2 + $i * M_PI / 5;
            $pts[] = (int) round($x + $r * cos($a)); $pts[] = (int) round($y + $r * sin($a));
        }
        imagefilledpolygon($im, $pts, $c('#ffd97a'));
        imagepolygon($im, $pts, $c('#e8b84a'));
    }

    /** مستطيل بزوايا دائرية */
    private static function roundRect($im, int $x0, int $y0, int $x1, int $y1, int $r, int $col): void
    {
        imagefilledrectangle($im, $x0 + $r, $y0, $x1 - $r, $y1, $col);
        imagefilledrectangle($im, $x0, $y0 + $r, $x1, $y1 - $r, $col);
        foreach ([[$x0 + $r, $y0 + $r], [$x1 - $r, $y0 + $r], [$x0 + $r, $y1 - $r], [$x1 - $r, $y1 - $r]] as [$x, $y]) {
            imagefilledellipse($im, $x, $y, 2 * $r, 2 * $r, $col);
        }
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
