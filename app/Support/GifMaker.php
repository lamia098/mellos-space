<?php

namespace App\Support;

/**
 * يحوّل صورة "لقطات" (شبكة 3×2 أو 2×2) إلى GIF متحرك حقيقي باستخدام GD فقط.
 * - يقص كل لقطة ويثبّتها (محاذاة تلقائية عشان ما ترجف)
 * - لوحة ألوان وحدة لكل اللقطات (عشان الألوان ما ترمش)
 * - ذهاب وإياب عشان الحركة تكون ناعمة
 */
class GifMaker
{
    public static function fromSheet(string $sheet, int $size = 480, int $delay = 0, float $seconds = 8): ?string
    {
        if (! function_exists('imagecreatefromstring') || ! function_exists('imagegif')) {
            return null;
        }
        $src = @imagecreatefromstring($sheet);
        if (! $src) {
            return null;
        }
        $W = imagesx($src); $H = imagesy($src);
        // صورة عرضية = 3 أعمدة × صفين (6 لقطات)، مربعة = 2×2 (4 لقطات)
        [$cols, $rows] = $W > $H * 1.3 ? [3, 2] : [2, 2];
        $w = intdiv($W, $cols); $h = intdiv($H, $rows);
        $ix = (int) round($w * 0.03); $iy = (int) round($h * 0.03);
        $cw = $w - 2 * $ix; $ch = $h - 2 * $iy;

        $cells = [];
        for ($r = 0; $r < $rows; $r++) {
            for ($c = 0; $c < $cols; $c++) {
                $cells[] = [$c * $w + $ix, $r * $h + $iy];
            }
        }

        // محاذاة: كل لقطة نطابقها مع اللي قبلها (إزاحة صغيرة) عشان الشخصيات ما تتنطط
        $thumb = 128; $max = 8;   // بحث ±8 بكسل في الصورة المصغرة
        $prev = null; $shift = [0, 0];
        foreach ($cells as $i => [$x, $y]) {
            $t = self::thumb($src, $x, $y, $cw, $ch, $thumb, $max);
            if ($prev !== null) {
                [$dx, $dy, $best, $zero] = self::align($prev, $t, $thumb, $max);
                // نقبل الإزاحة بس لو حسّنت المطابقة فعلاً (لو تغيّر المشهد نخليها)
                if ($best < $zero * 0.85 && $best < 40) {
                    $k = $cw / $thumb;
                    $cells[$i][0] += (int) round($dx * $k);
                    $cells[$i][1] += (int) round($dy * $k);
                    $t = self::thumb($src, $cells[$i][0], $cells[$i][1], $cw, $ch, $thumb, $max);
                }
            }
            $prev = $t;
        }

        // نقص اللقطات بالمقاس النهائي
        $true = [];
        foreach ($cells as [$x, $y]) {
            $x = max(0, min($W - $cw, $x)); $y = max(0, min($H - $ch, $y));
            $f = imagecreatetruecolor($size, $size);
            imagecopyresampled($f, $src, 0, 0, $x, $y, $size, $size, $cw, $ch);
            $true[] = $f;
        }
        imagedestroy($src);

        // لوحة ألوان مشتركة من كل اللقطات
        $n = count($true);
        $strip = imagecreatetruecolor($size, $size * $n);
        foreach ($true as $i => $f) {
            imagecopy($strip, $f, 0, $i * $size, 0, 0, $size, $size);
        }
        imagetruecolortopalette($strip, false, 256);

        $gifs = [];
        foreach ($true as $f) {
            $p = imagecreate($size, $size);
            imagepalettecopy($p, $strip);
            imagecopy($p, $f, 0, 0, 0, 0, $size, $size);
            ob_start();
            imagegif($p);
            $gifs[] = ob_get_clean();
            imagedestroy($p);
            imagedestroy($f);
        }
        imagedestroy($strip);

        // ذهاب وإياب: 1 2 3 … n … 3 2
        $loop = $gifs;
        for ($i = $n - 2; $i >= 1; $i--) {
            $loop[] = $gifs[$i];
        }
        $delay = $delay ?: 16;

        // نكرر الحركة لين يصير طول الـGIF تقريباً $seconds ثواني
        $cycle  = count($loop) * $delay;                 // بأجزاء من مئة من الثانية
        $repeat = max(1, (int) round($seconds * 100 / $cycle));
        $all = [];
        for ($r = 0; $r < $repeat; $r++) {
            array_push($all, ...$loop);
        }

        return self::assemble($all, $size, $delay);
    }

    /** نسخة رمادية صغيرة من اللقطة (مع هامش للبحث) */
    private static function thumb($src, int $x, int $y, int $cw, int $ch, int $t, int $m): array
    {
        $k = $cw / $t;
        $pad = (int) round($m * $k);
        $img = imagecreatetruecolor($t + 2 * $m, $t + 2 * $m);
        imagecopyresampled($img, $src, 0, 0, max(0, $x - $pad), max(0, $y - $pad), $t + 2 * $m, $t + 2 * $m, $cw + 2 * $pad, $ch + 2 * $pad);
        $px = [];
        for ($j = 0; $j < $t + 2 * $m; $j++) {
            for ($i = 0; $i < $t + 2 * $m; $i++) {
                $c = imagecolorat($img, $i, $j);
                $px[$j][$i] = (($c >> 16) & 255) * 0.3 + (($c >> 8) & 255) * 0.59 + ($c & 255) * 0.11;
            }
        }
        imagedestroy($img);

        return $px;
    }

    /** أفضل إزاحة (dx,dy) تخلي اللقطة b تطابق a */
    private static function align(array $a, array $b, int $t, int $m): array
    {
        $diff = function (int $dx, int $dy) use ($a, $b, $t, $m) {
            $s = 0; $n = 0;
            for ($j = 10; $j < $t - 10; $j += 3) {
                for ($i = 10; $i < $t - 10; $i += 3) {
                    $s += abs($a[$j + $m][$i + $m] - $b[$j + $m + $dy][$i + $m + $dx]);
                    $n++;
                }
            }

            return $s / max(1, $n);
        };
        $zero = $diff(0, 0); $best = $zero; $bx = 0; $by = 0;
        for ($dy = -$m; $dy <= $m; $dy++) {
            for ($dx = -$m; $dx <= $m; $dx++) {
                $d = $diff($dx, $dy);
                if ($d < $best) { $best = $d; $bx = $dx; $by = $dy; }
            }
        }

        return [$bx, $by, $best, $zero];
    }

    /** يجمع عدة صور GIF (من GD) في GIF واحد متحرك يعيد نفسه */
    public static function assemble(array $frames, int $size, int $delay): string
    {
        $out = 'GIF89a' . pack('v', $size) . pack('v', $size) . "\x00\x00\x00";
        $out .= "\x21\xFF\x0BNETSCAPE2.0\x03\x01\x00\x00\x00";   // تكرار للأبد

        foreach ($frames as $f) {
            $flags   = ord($f[10]);
            $hasGct  = $flags & 0x80;
            $gctLen  = $hasGct ? 3 * (2 << ($flags & 0x07)) : 0;
            $gct     = substr($f, 13, $gctLen);
            $p       = 13 + $gctLen;

            // تخطّي أي extension قبل الصورة
            while (isset($f[$p]) && $f[$p] === "\x21") {
                $p += 2;
                while (($len = ord($f[$p])) !== 0) {
                    $p += $len + 1;
                }
                $p++;
            }
            if (! isset($f[$p]) || $f[$p] !== "\x2C") {
                continue;
            }

            $desc = substr($f, $p, 10);
            $data = substr($f, $p + 10, -1);   // بدون trailer 0x3B

            if ($hasGct) {
                $desc[9] = chr(0x80 | ($flags & 0x07));   // local color table
            }

            $out .= "\x21\xF9\x04\x04" . pack('v', $delay) . "\x00\x00";  // graphic control
            $out .= $desc . $gct . $data;
        }

        return $out . "\x3B";
    }
}
