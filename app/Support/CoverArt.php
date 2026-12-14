<?php

namespace App\Support;

use App\Models\Buku;

/**
 * Membuat sampul buku (SVG) yang unik untuk setiap buku.
 *
 * Dipakai sebagai fallback ketika buku belum punya cover_img asli,
 * sehingga katalog tidak lagi menampilkan satu gambar yang sama berulang-ulang.
 */
class CoverArt
{
    /**
     * Palet warna per kategori: [hue awal, hue akhir].
     */
    private const PALETTES = [
        'Bisnis Daring & Pemasaran (BDP)' => [206, 190],
        'Akuntansi & Keuangan (AKL)' => [152, 168],
        'Tata Kelola Perkantoran (OTKP)' => [24, 38],
        'Usaha Perjalanan Wisata (UPW)' => [186, 174],
        'Tata Boga' => [342, 356],
        'Perhotelan' => [268, 286],
        'Novel & Sastra' => [318, 332],
        'Umum & Self Improvement' => [222, 236],
    ];

    public static function render(Buku $buku): string
    {
        $judul = self::displayTitle((string) $buku->judul_buku);
        $penulis = trim((string) $buku->penulis) ?: 'Anonim';
        $penerbit = trim((string) $buku->penerbit);
        $kategori = trim((string) $buku->kategori) ?: 'Umum';
        $tahun = trim((string) $buku->tahun_terbit);
        $tahunBos = trim((string) $buku->tahun_anggaran_bos);
        $kode = trim((string) $buku->kode_barcode);

        $hash = crc32($judul . '|' . $penulis . '|' . $kode);
        $palette = self::PALETTES[$kategori] ?? [218, 232];
        $shift = ($hash % 15) - 7;

        $hue1 = self::hue($palette[0] + $shift);
        $hue2 = self::hue($palette[1] + $shift);
        $accent = self::hue($hue1 + 18);

        $bg1 = self::hsl($hue1, 54, 33);
        $bg2 = self::hsl($hue2, 62, 16);
        $accentColor = self::hsl($accent, 82, 66);

        $initial = self::e(mb_strtoupper(mb_substr($judul, 0, 1)));
        $kategoriPill = self::e(self::ellipsis(mb_strtoupper($kategori), 34));
        $pillWidth = max(70, (int) round(mb_strlen($kategoriPill) * 6.4 + 26));

        [$titleLines, $titleSize] = self::fitTitle($judul);
        $titleLineHeight = (int) round($titleSize * 1.22);
        $titleTop = 186;

        $titleSvg = '';
        foreach ($titleLines as $i => $line) {
            $y = $titleTop + ($i * $titleLineHeight);
            $titleSvg .= sprintf(
                '    <text x="30" y="%d" font-family="Georgia, \'Times New Roman\', serif" font-size="%d" font-weight="700" fill="#ffffff" letter-spacing="-0.2">%s</text>' . "\n",
                $y,
                $titleSize,
                self::e($line)
            );
        }
        $titleBottom = $titleTop + (max(count($titleLines) - 1, 0) * $titleLineHeight);

        $authorY = min($titleBottom + 38, 408);
        $metaY = 468;
        $footerY = 492;
        $barY = 540;

        $penulisText = self::e(self::ellipsis($penulis, 44));
        $penerbitText = self::e(self::ellipsis($penerbit, 42));
        $metaText = self::e(self::ellipsis(trim(implode(' • ', array_filter([$penerbit, $tahun]))), 52));
        $bosText = $tahunBos !== '' ? self::e('DANA BOS ' . $tahunBos) : '';
        $kodeText = self::e($kode);
        $ariaLabel = self::e('Sampul ' . $kode);

        $circle1 = 120 + ($hash % 90);
        $circle2 = 240 + (($hash >> 3) % 120);
        $rotation = $hash % 360;

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="400" height="560" viewBox="0 0 400 560" role="img" aria-label="{$ariaLabel}">
  <defs>
    <linearGradient id="bg" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0%" stop-color="{$bg1}"/>
      <stop offset="100%" stop-color="{$bg2}"/>
    </linearGradient>
    <linearGradient id="spine" x1="0" y1="0" x2="1" y2="0">
      <stop offset="0%" stop-color="{$bg2}"/>
      <stop offset="100%" stop-color="{$bg1}"/>
    </linearGradient>
  </defs>

  <rect width="400" height="560" fill="url(#bg)"/>
  <rect x="0" y="0" width="13" height="560" fill="url(#spine)"/>
  <rect x="13" y="0" width="2" height="560" fill="{$accentColor}" opacity="0.55"/>

  <circle cx="{$circle1}" cy="470" r="{$circle2}" fill="{$accentColor}" opacity="0.07"/>
  <circle cx="352" cy="132" r="{$circle1}" fill="{$accentColor}" opacity="0.10"/>
  <g transform="rotate({$rotation} 330 420)" opacity="0.10">
    <rect x="268" y="360" width="130" height="130" fill="none" stroke="{$accentColor}" stroke-width="2"/>
  </g>

  <text x="392" y="82" text-anchor="end" font-family="'Segoe UI', Arial, sans-serif" font-size="200" font-weight="800" fill="#ffffff" opacity="0.06">{$initial}</text>

  <text x="30" y="52" font-family="'Segoe UI', Arial, sans-serif" font-size="9" letter-spacing="2.4" fill="#ffffff" opacity="0.72">PERPUSTAKAAN</text>
  <text x="30" y="68" font-family="'Segoe UI', Arial, sans-serif" font-size="13" font-weight="700" letter-spacing="0.6" fill="#ffffff" opacity="0.92">SMKN 1 METRO</text>
  <text x="370" y="52" text-anchor="end" font-family="'Segoe UI', Arial, sans-serif" font-size="9" letter-spacing="1.2" fill="#ffffff" opacity="0.6">{$kodeText}</text>

  <rect x="30" y="98" width="{$pillWidth}" height="24" rx="12" fill="#ffffff" opacity="0.16"/>
  <rect x="30" y="98" width="{$pillWidth}" height="24" rx="12" fill="none" stroke="{$accentColor}" stroke-opacity="0.5"/>
  <text x="43" y="114" font-family="'Segoe UI', Arial, sans-serif" font-size="9.5" font-weight="700" letter-spacing="0.6" fill="#ffffff">{$kategoriPill}</text>

  <line x1="30" y1="146" x2="86" y2="146" stroke="{$accentColor}" stroke-width="3" stroke-linecap="round"/>

  {$titleSvg}
  <text x="30" y="{$authorY}" font-family="'Segoe UI', Arial, sans-serif" font-size="13" font-weight="600" fill="#ffffff" opacity="0.88">{$penulisText}</text>

  <line x1="30" y1="440" x2="370" y2="440" stroke="#ffffff" stroke-opacity="0.18"/>

  <text x="30" y="{$metaY}" font-family="'Segoe UI', Arial, sans-serif" font-size="11" fill="#ffffff" opacity="0.78">{$metaText}</text>
  <text x="30" y="{$footerY}" font-family="'Segoe UI', Arial, sans-serif" font-size="9.5" letter-spacing="1" fill="{$accentColor}" opacity="0.95">{$bosText}</text>

  <rect x="34" y="{$barY}" width="46" height="3" rx="1.5" fill="{$accentColor}"/>
  <rect x="86" y="{$barY}" width="14" height="3" rx="1.5" fill="#ffffff" opacity="0.35"/>
</svg>
SVG;
    }

    /**
     * Bersihkan judul dari kode internal agar enak dibaca di sampul.
     */
    private static function displayTitle(string $title): string
    {
        $title = preg_replace('/^BTP-\([^)]*\)\s*/i', '', $title);
        $title = preg_replace('/\((?:Batch\s*\d+|Satuan|HET)\)/i', ' ', $title);
        $title = preg_replace('/\b(?:fase\s+[a-f]|kurikulum\s+merdeka|edisi\s+revisi)\b/i', ' ', $title);
        $title = preg_replace('/\s+/', ' ', $title);

        return trim($title, " -–,.") ?: 'Tanpa Judul';
    }

    /**
     * @return array{0: array<int, string>, 1: int}
     */
    private static function fitTitle(string $judul): array
    {
        $maxLines = 5;
        $lineHeight = 1.24;
        $maxHeight = 218;

        foreach ([30, 28, 26, 24, 22, 20, 18] as $size) {
            $charsPerLine = max(10, (int) floor(340 / ($size * 0.56)));
            $lines = self::wrap($judul, $charsPerLine);

            if (count($lines) <= $maxLines && count($lines) * $size * $lineHeight <= $maxHeight) {
                return [$lines, $size];
            }
        }

        $charsPerLine = max(10, (int) floor(340 / (18 * 0.56)));
        $lines = array_slice(self::wrap($judul, $charsPerLine), 0, $maxLines);

        if ($lines) {
            $last = array_key_last($lines);
            $lines[$last] = self::ellipsis($lines[$last], max(8, $charsPerLine - 1));
        }

        return [$lines, 18];
    }

    /**
     * @return array<int, string>
     */
    private static function wrap(string $text, int $maxChars): array
    {
        $words = preg_split('/\s+/', trim($text)) ?: [];
        $lines = [];
        $line = '';

        foreach ($words as $word) {
            while (mb_strlen($word) > $maxChars) {
                if ($line !== '') {
                    $lines[] = $line;
                    $line = '';
                }
                $lines[] = mb_substr($word, 0, $maxChars);
                $word = mb_substr($word, $maxChars);
            }

            $candidate = $line === '' ? $word : $line . ' ' . $word;

            if (mb_strlen($candidate) <= $maxChars) {
                $line = $candidate;
            } else {
                if ($line !== '') {
                    $lines[] = $line;
                }
                $line = $word;
            }
        }

        if ($line !== '') {
            $lines[] = $line;
        }

        return $lines;
    }

    private static function ellipsis(string $text, int $maxChars): string
    {
        $text = trim($text);

        return mb_strlen($text) > $maxChars
            ? rtrim(mb_substr($text, 0, $maxChars - 1)) . '…'
            : $text;
    }

    private static function hue(int $hue): int
    {
        return (($hue % 360) + 360) % 360;
    }

    private static function hsl(int $h, int $s, int $l): string
    {
        return sprintf('hsl(%d, %d%%, %d%%)', $h, $s, $l);
    }

    private static function e(string $text): string
    {
        return htmlspecialchars($text, ENT_QUOTES | ENT_XML1, 'UTF-8');
    }
}
