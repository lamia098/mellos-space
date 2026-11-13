<?php

namespace App\Support;

/**
 * يحوّل صورة "4 لقطات" (شبكة 2×2) إلى GIF متحرك حقيقي باستخدام GD فقط.
 */
class GifMaker
{
    /**
     * @param  string  $sheet  بيانات صورة PNG/JPEG فيها 4 لقطات بشبكة 2×2
     * @param  int  $size  مقاس كل لقطة بالبكسل في الـGIF
     * @param  int  $delay  مدة كل لقطة (بأجزاء من مئة من الثانية)
     */
    public static function fromSheet(string $sheet, int $size = 480, int $delay = 16): ?string
    {
        if (! function_exists('imagecreatefromstring') || ! function_exists('imagegif')) {
            return null;
        }
        $src = @imagecreatefromstring($sheet);
        if (! $src) {
            return null;
        }
        $w = intdiv(imagesx($src), 2);
        $h = intdiv(imagesy($src), 2);
        // نقص شوي من أطراف كل لقطة عشان ما تطلع خطوط الفواصل
        $ix = (int) round($w * 0.025); $iy = (int) round($h * 0.025);

        $frames = [];
        foreach ([[0, 0], [1, 0], [0, 1], [1, 1]] as [$cx, $cy]) {
            $frame = imagecreatetruecolor($size, $size);
            imagecopyresampled($frame, $src, 0, 0, $cx * $w + $ix, $cy * $h + $iy, $size, $size, $w - 2 * $ix, $h - 2 * $iy);
            imagetruecolortopalette($frame, true, 255);
            ob_start();
            imagegif($frame);
            $frames[] = ob_get_clean();
            imagedestroy($frame);
        }
        imagedestroy($src);

        // ذهاب وإياب (1 2 3 4 3 2) عشان الحركة تكون ناعمة وما تقفز
        $loop = [$frames[0], $frames[1], $frames[2], $frames[3], $frames[2], $frames[1]];

        return self::assemble($loop, $size, $delay);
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
