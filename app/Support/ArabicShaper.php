<?php

namespace App\Support;

/**
 * يوصّل الحروف العربية (أشكال أول/وسط/آخر الكلمة) ويعكس الترتيب للرسم من اليسار لليمين،
 * عشان GD يرسم الاسم العربي صح بخط ثمانية.
 */
class ArabicShaper
{
    /** حرف => [معزول، آخر، أول، وسط] — null = الحرف ما يتصل باللي بعده */
    private const FORMS = [
        0x0621 => [0x0621, null, null, null],
        0x0622 => [0x0622, 0xFE82, null, null],
        0x0623 => [0x0623, 0xFE84, null, null],
        0x0624 => [0x0624, 0xFE86, null, null],
        0x0625 => [0x0625, 0xFE88, null, null],
        0x0626 => [0x0626, 0xFE8A, 0xFE8B, 0xFE8C],
        0x0627 => [0x0627, 0xFE8E, null, null],
        0x0628 => [0x0628, 0xFE90, 0xFE91, 0xFE92],
        0x0629 => [0x0629, 0xFE94, null, null],
        0x062A => [0x062A, 0xFE96, 0xFE97, 0xFE98],
        0x062B => [0x062B, 0xFE9A, 0xFE9B, 0xFE9C],
        0x062C => [0x062C, 0xFE9E, 0xFE9F, 0xFEA0],
        0x062D => [0x062D, 0xFEA2, 0xFEA3, 0xFEA4],
        0x062E => [0x062E, 0xFEA6, 0xFEA7, 0xFEA8],
        0x062F => [0x062F, 0xFEAA, null, null],
        0x0630 => [0x0630, 0xFEAC, null, null],
        0x0631 => [0x0631, 0xFEAE, null, null],
        0x0632 => [0x0632, 0xFEB0, null, null],
        0x0633 => [0x0633, 0xFEB2, 0xFEB3, 0xFEB4],
        0x0634 => [0x0634, 0xFEB6, 0xFEB7, 0xFEB8],
        0x0635 => [0x0635, 0xFEBA, 0xFEBB, 0xFEBC],
        0x0636 => [0x0636, 0xFEBE, 0xFEBF, 0xFEC0],
        0x0637 => [0x0637, 0xFEC2, 0xFEC3, 0xFEC4],
        0x0638 => [0x0638, 0xFEC6, 0xFEC7, 0xFEC8],
        0x0639 => [0x0639, 0xFECA, 0xFECB, 0xFECC],
        0x063A => [0x063A, 0xFECE, 0xFECF, 0xFED0],
        0x0641 => [0x0641, 0xFED2, 0xFED3, 0xFED4],
        0x0642 => [0x0642, 0xFED6, 0xFED7, 0xFED8],
        0x0643 => [0x0643, 0xFEDA, 0xFEDB, 0xFEDC],
        0x0644 => [0x0644, 0xFEDE, 0xFEDF, 0xFEE0],
        0x0645 => [0x0645, 0xFEE2, 0xFEE3, 0xFEE4],
        0x0646 => [0x0646, 0xFEE6, 0xFEE7, 0xFEE8],
        0x0647 => [0x0647, 0xFEEA, 0xFEEB, 0xFEEC],
        0x0648 => [0x0648, 0xFEEE, null, null],
        0x0649 => [0x0649, 0xFEF0, null, null],
        0x064A => [0x064A, 0xFEF2, 0xFEF3, 0xFEF4],
        0x067E => [0x067E, 0xFB57, 0xFB58, 0xFB59],
        0x0686 => [0x0686, 0xFB7B, 0xFB7C, 0xFB7D],
        0x06AF => [0x06AF, 0xFB93, 0xFB94, 0xFB95],
        0x06CC => [0x06CC, 0xFBFD, 0xFBFE, 0xFBFF],
    ];

    /** لام + ألف => [معزول، آخر] */
    private const LAM_ALEF = [
        0x0622 => [0xFEF5, 0xFEF6], 0x0623 => [0xFEF7, 0xFEF8],
        0x0625 => [0xFEF9, 0xFEFA], 0x0627 => [0xFEFB, 0xFEFC],
    ];

    public static function visual(string $text): string
    {
        if (! preg_match('/[\x{0600}-\x{06FF}]/u', $text)) {
            return $text;
        }
        // نشيل التشكيل والتطويل
        $text = preg_replace('/[\x{064B}-\x{065F}\x{0670}\x{0640}]/u', '', $text);
        $cp = array_map(fn ($ch) => mb_ord($ch, 'UTF-8'), mb_str_split($text, 1, 'UTF-8'));
        $n = count($cp); $out = [];

        $joinsNext = fn ($c) => isset(self::FORMS[$c]) && self::FORMS[$c][2] !== null;   // يتصل باللي بعده
        $isArabic = fn ($c) => isset(self::FORMS[$c]);

        for ($i = 0; $i < $n; $i++) {
            $c = $cp[$i];
            if (! $isArabic($c)) { $out[] = $c; continue; }
            $prevJoins = $i > 0 && $joinsNext($cp[$i - 1]);

            // لام ألف
            if ($c === 0x0644 && $i + 1 < $n && isset(self::LAM_ALEF[$cp[$i + 1]])) {
                $out[] = self::LAM_ALEF[$cp[$i + 1]][$prevJoins ? 1 : 0];
                $i++;
                continue;
            }

            $nextJoins = $i + 1 < $n && $isArabic($cp[$i + 1]) && $joinsNext($c);
            [$iso, $fin, $ini, $med] = self::FORMS[$c];
            if ($prevJoins && $nextJoins && $med) $out[] = $med;
            elseif ($prevJoins && $fin) $out[] = $fin;
            elseif ($nextJoins && $ini) $out[] = $ini;
            else $out[] = $iso;
        }

        // نعكس الترتيب (الكلمات العربية من اليمين لليسار)، ونرجّع الكلمات اللاتينية/الأرقام بترتيبها
        $chars = array_map(fn ($c) => mb_chr($c, 'UTF-8'), $out);
        $runs = []; $buf = ''; $ltr = null;
        foreach ($chars as $ch) {
            $isL = (bool) preg_match('/[A-Za-z0-9]/', $ch);
            if ($ch === ' ') { $buf .= $ch; continue; }
            if ($ltr !== null && $isL !== $ltr) { $runs[] = [$ltr, $buf]; $buf = ''; }
            $ltr = $isL; $buf .= $ch;
        }
        if ($buf !== '') $runs[] = [$ltr, $buf];

        $res = '';
        foreach (array_reverse($runs) as [$l, $s]) {
            $res .= $l ? trim($s) . ' ' : implode('', array_reverse(mb_str_split($s, 1, 'UTF-8')));
        }

        return trim(preg_replace('/\s+/u', ' ', $res));
    }
}
