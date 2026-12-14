<?php

namespace App\Console\Commands;

use App\Models\Buku;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;

class FetchBookCovers extends Command
{
    protected $signature = 'buku:fetch-covers
        {--limit=0 : Batasi jumlah buku yang dicek}
        {--force : Cek ulang buku yang sudah memiliki sampul}
        {--source=all : Sumber yang dipakai: google, openlibrary, liniswara (pisahkan dengan koma) atau all}
        {--no-download : Simpan URL asli saja, jangan unduh gambar ke public/images/covers}
        {--dry-run : Tampilkan hasil pencarian tanpa menyimpan apa pun}';

    protected $description = 'Cari sampul buku otomatis berdasarkan ISBN/judul (Google Books, Open Library, dan situs penerbit Liniswara)';

    /** @var array<int, string> */
    private array $sources;

    private bool $googleQuotaExhausted = false;

    /** @var array<string, array<int, array<string, mixed>>> */
    private array $liniswaraCache = [];

    public function handle(): int
    {
        $this->sources = $this->resolveSources();

        $query = Buku::query();

        if (! $this->option('force')) {
            $query->where(function ($q) {
                $q->whereNull('cover_img')->orWhere('cover_img', '');
            });
        }

        $limit = (int) $this->option('limit');
        if ($limit > 0) {
            $query->limit($limit);
        }

        $books = $query->orderBy('id_buku')->get();

        if ($books->isEmpty()) {
            $this->info('Semua buku sudah memiliki sampul.');

            return self::SUCCESS;
        }

        $this->info("Mengecek sampul untuk {$books->count()} buku (sumber: " . implode(', ', $this->sources) . ')...');
        $this->newLine();

        $found = 0;
        $notFound = 0;
        $downloaded = 0;
        $failedDownload = 0;
        $perSource = array_fill_keys($this->sources, 0);
        $dryRun = (bool) $this->option('dry-run');

        foreach ($books as $buku) {
            $isbn = preg_replace('/[^0-9Xx]/', '', (string) $buku->isbn);
            $result = null;

            if (strlen($isbn) >= 10) {
                if (in_array('google', $this->sources, true) && ! $this->googleQuotaExhausted) {
                    $url = $this->findFromGoogleBooks($isbn);
                    if ($url) {
                        $result = ['source' => 'google', 'url' => $url];
                    }
                }

                if (! $result && in_array('openlibrary', $this->sources, true)) {
                    $url = $this->findFromOpenLibrary($isbn);
                    if ($url) {
                        $result = ['source' => 'openlibrary', 'url' => $url];
                    }
                }
            }

            if (! $result && in_array('liniswara', $this->sources, true)) {
                $match = $this->findFromLiniswara($buku);
                if ($match) {
                    $result = ['source' => 'liniswara', 'url' => $match['image'], 'match' => $match['name']];
                }
            }

            if (! $result) {
                $notFound++;
                continue;
            }

            $perSource[$result['source']]++;
            $found++;
            $label = "[{$result['source']}] {$buku->kode_barcode} - {$buku->judul_buku}";

            if ($dryRun) {
                $this->line("DRY {$label}");
                if (isset($result['match'])) {
                    $this->line('     cocok: ' . $result['match']);
                }
                $this->line('     gambar: ' . $result['url']);
                continue;
            }

            $coverValue = $result['url'];

            if (! $this->option('no-download')) {
                $local = $this->downloadCover($result['url'], $buku->kode_barcode);

                if ($local) {
                    $coverValue = $local;
                    $downloaded++;
                } else {
                    $failedDownload++;
                    $this->warn("     unduh gagal, memakai URL asli: {$result['url']}");
                }
            }

            $buku->cover_img = $coverValue;
            $buku->save();

            $this->line("[OK] {$label}");
            if (isset($result['match'])) {
                $this->line('     cocok: ' . $result['match']);
            }
        }

        $this->newLine();
        $this->info("Selesai. Ditemukan: {$found}, belum ditemukan: {$notFound}.");

        $summary = [];
        foreach ($perSource as $source => $count) {
            $summary[] = "{$source}: {$count}";
        }
        $this->line('Per sumber  : ' . implode(', ', $summary));
        $this->line("Diunduh ke server: {$downloaded}, gagal unduh: {$failedDownload}.");

        if ($notFound > 0) {
            $this->line('Buku yang belum dapat sampul asli akan memakai sampul unik hasil "php artisan buku:generate-covers".');
        }

        return self::SUCCESS;
    }

    /**
     * @return array<int, string>
     */
    private function resolveSources(): array
    {
        $allowed = ['google', 'openlibrary', 'liniswara'];
        $option = strtolower(trim((string) $this->option('source')));

        if ($option === '' || $option === 'all') {
            return $allowed;
        }

        $picked = array_values(array_filter(array_map('trim', explode(',', $option)), function ($source) use ($allowed) {
            return in_array($source, $allowed, true);
        }));

        return $picked ?: $allowed;
    }

    private function findFromGoogleBooks(string $isbn): ?string
    {
        try {
            $res = Http::timeout(8)
                ->withHeaders(['User-Agent' => 'PerpustakaanSMKN1Metro/1.0'])
                ->get('https://www.googleapis.com/books/v1/volumes', [
                    'q' => 'isbn:' . $isbn,
                    'fields' => 'items(volumeInfo/imageLinks)',
                ]);

            if ((int) $res->status() === 429) {
                $this->googleQuotaExhausted = true;
                $this->warn('Kuota Google Books habis (HTTP 429). Sumber ini dilewati untuk sisa proses.');

                return null;
            }

            if (! $res->ok()) {
                return null;
            }

            $links = $res->json('items.0.volumeInfo.imageLinks');
            $url = $links['thumbnail'] ?? $links['smallThumbnail'] ?? null;

            return $url ? preg_replace('/^http:\/\//i', 'https://', $url) : null;
        } catch (\Throwable $e) {
            return null;
        }
    }

    private function findFromOpenLibrary(string $isbn): ?string
    {
        $url = "https://covers.openlibrary.org/b/isbn/{$isbn}-M.jpg?default=false";

        try {
            $res = Http::timeout(8)
                ->withHeaders(['User-Agent' => 'PerpustakaanSMKN1Metro/1.0'])
                ->head($url);

            if (! $res->ok()) {
                return null;
            }

            $type = strtolower((string) $res->header('Content-Type'));
            $length = (int) $res->header('Content-Length');

            if (str_contains($type, 'image') && ($length === 0 || $length > 1000)) {
                return $url;
            }

            return null;
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * Cari sampul dari toko resmi penerbit Liniswara (WooCommerce Store API).
     *
     * @return array{name: string, image: string}|null
     */
    private function findFromLiniswara(Buku $buku): ?array
    {
        if (stripos((string) $buku->penerbit, 'liniswara') === false) {
            return null;
        }

        $products = $this->searchLiniswaraProducts($buku);

        if (! $products) {
            return null;
        }

        $best = null;
        $bestScore = 0;

        foreach ($products as $product) {
            $name = (string) ($product['name'] ?? '');
            $image = (string) ($product['images'][0]['src'] ?? '');

            if ($name === '' || $image === '') {
                continue;
            }

            if (! $this->isConfidentMatch($buku->judul_buku, $name)) {
                continue;
            }

            $score = similar_text($this->normalize($this->titleCore($buku->judul_buku)), $this->normalize($this->titleCore($name)));

            if ($score > $bestScore) {
                $bestScore = $score;
                $best = ['name' => $name, 'image' => $image];
            }
        }

        return $best;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function searchLiniswaraProducts(Buku $buku): array
    {
        foreach ($this->searchQueries($buku) as $query) {
            if (array_key_exists($query, $this->liniswaraCache)) {
                if ($this->liniswaraCache[$query] !== []) {
                    return $this->liniswaraCache[$query];
                }

                continue;
            }

            try {
                $res = Http::timeout(15)
                    ->withHeaders([
                        'User-Agent' => 'PerpustakaanSMKN1Metro/1.0',
                        'Accept' => 'application/json',
                    ])
                    ->get('https://liniswara.com/wp-json/wc/store/v1/products', [
                        'search' => $query,
                        'per_page' => 30,
                    ]);

                if (! $res->ok()) {
                    $this->liniswaraCache[$query] = [];
                    continue;
                }

                $items = $res->json();
                $items = is_array($items) ? $items : [];
                $this->liniswaraCache[$query] = $items;

                if ($items !== []) {
                    return $items;
                }
            } catch (\Throwable $e) {
                $this->liniswaraCache[$query] = [];
            }

            usleep(250000);
        }

        return [];
    }

    /**
     * Buat beberapa variasi kata kunci. Pencarian toko Liniswara bersifat
     * literal, jadi tanda hubung/koma dan ejaan asli perlu dipertahankan.
     *
     * @return array<int, string>
     */
    private function searchQueries(Buku $buku): array
    {
        $raw = (string) $buku->judul_buku;
        $raw = preg_replace('/^BTP-\([^)]*\)\s*/i', ' ', $raw);
        $raw = preg_replace('/\((?:Batch\s*\d+|Satuan|HET)\)/i', ' ', $raw);
        $raw = preg_replace('/\b(?:fase\s+[a-f]|kurikulum\s+merdeka|edisi\s+revisi|revisi|untuk)\b/i', ' ', $raw);
        $raw = preg_replace('/\b(?:smk\s*\/?\s*mak|sma\s*\/?\s*ma(?:\s*\/?\s*smk\s*\/?\s*mak)?)\b/i', ' ', $raw);
        $raw = preg_replace('/\bkelas\s*(?:xii|xi|x|10|11|12)\b/i', ' ', $raw);
        $raw = $this->fixSpelling($raw);
        $raw = trim(preg_replace('/\s+/', ' ', $raw), " -–,.");

        $main = trim(preg_replace('/\([^)]*\)/', ' ', $raw));
        $main = trim(preg_replace('/\s+/', ' ', $main), " -–,.");
        $full = trim(preg_replace('/[()]/', ' ', $raw));
        $full = trim(preg_replace('/\s+/', ' ', $full), " -–,.");

        $queries = [];

        foreach ([$main, $full] as $base) {
            if ($base === '' || mb_strlen($base) < 5) {
                continue;
            }

            $queries[] = $base;

            $words = preg_split('/\s+/', $base) ?: [];
            $max = min(6, count($words) - 1);

            for ($n = $max; $n >= 2; $n--) {
                $candidate = implode(' ', array_slice($words, 0, $n));
                if (mb_strlen($candidate) >= 5) {
                    $queries[] = $candidate;
                }
            }
        }

        return array_values(array_unique($queries));
    }

    private function fixSpelling(string $text): string
    {
        return str_ireplace([
            'ditempat' => 'di Tempat',
            'diluar' => 'di Luar',
            'dilingkungan' => 'di Lingkungan',
            'disekitar' => 'di Sekitar',
            'didalam' => 'di Dalam',
        ], [
            'di Tempat',
            'di Luar',
            'di Lingkungan',
            'di Sekitar',
            'di Dalam',
        ], $text);
    }

    private function isConfidentMatch(string $bookTitle, string $candidateTitle): bool
    {
        $bookFull = $this->titleCore($bookTitle);
        $candidateFull = $this->titleCore($candidateTitle);
        $bookMain = $this->mainCore($bookTitle);
        $candidateMain = $this->mainCore($candidateTitle);

        if ($bookFull === '' || $candidateFull === '') {
            return false;
        }

        if ($this->classLevel($bookTitle) !== $this->classLevel($candidateTitle)) {
            return false;
        }

        if ($this->volume($bookTitle) !== $this->volume($candidateTitle)) {
            return false;
        }

        $hint = $this->categoryHint($bookTitle);
        if ($hint !== null && ! str_contains(' ' . $this->normalize($candidateTitle) . ' ', ' ' . $hint . ' ')) {
            return false;
        }

        $bookTokens = $this->tokens($bookFull);
        $candidateTokens = $this->tokens($candidateFull);

        if ($bookTokens === [] || $candidateTokens === []) {
            return false;
        }

        $coverage = count(array_intersect($bookTokens, $candidateTokens)) / count($bookTokens);

        // Bandingkan bagian judul di luar tanda kurung agar keterangan kategori
        // tambahan dari toko (mis. "(Manajemen Perkantoran)") tidak dianggap salah.
        $bookMainTokens = $this->tokens($bookMain !== '' ? $bookMain : $bookFull);
        $candidateMainTokens = $this->tokens($candidateMain !== '' ? $candidateMain : $candidateFull);

        $precision = $bookMainTokens && $candidateMainTokens
            ? count(array_intersect($bookMainTokens, $candidateMainTokens)) / count($candidateMainTokens)
            : $coverage;

        if ($coverage < 0.9 || $precision < 0.85) {
            return false;
        }

        similar_text($bookFull, $candidateFull, $percent);

        return $percent >= 70;
    }

    private function titleCore(string $title): string
    {
        $title = str_replace(['&amp;', '&'], ' ', $title);
        $title = preg_replace('/^BTP-\([^)]*\)\s*/i', '', $title);
        $title = preg_replace('/\((?:Batch\s*\d+|Satuan|HET)\)/i', ' ', $title);
        $title = preg_replace('/\b(?:fase\s+[a-f]|kurikulum\s+merdeka|edisi\s+revisi|revisi|smk\s*\/?\s*mak|sma\s*\/?\s*ma(?:\s*\/?\s*smk\s*\/?\s*mak)?|vol\.?\s*\d+)\b/i', ' ', $title);
        $title = preg_replace('/\bkelas\s*(?:xii|xi|x|10|11|12)\b/i', ' ', $title);
        $title = preg_replace('/\b(?:untuk|bagi|yang|pada)\b/i', ' ', $title);
        $title = preg_replace('/\s+/', ' ', $title);

        return $this->normalize($title);
    }

    private function mainCore(string $title): string
    {
        $title = preg_replace('/^BTP-\([^)]*\)\s*/i', ' ', $title);
        $title = preg_replace('/\([^)]*\)/', ' ', $title);

        return $this->titleCore($title);
    }

    private function normalize(string $text): string
    {
        $text = strtolower(str_replace(['&amp;', '&'], ' ', $text));
        $text = str_replace([
            'ditempat' => 'di tempat',
            'diluar' => 'di luar',
            'dilingkungan' => 'di lingkungan',
            'disekitar' => 'di sekitar',
            'didalam' => 'di dalam',
            'project' => 'projek',
            'praktek' => 'praktik',
            'tehnik' => 'teknik',
            'analisa' => 'analisis',
        ], [
            'di tempat', 'di luar', 'di lingkungan', 'di sekitar', 'di dalam',
            'projek', 'praktik', 'teknik', 'analisis',
        ], $text);
        $text = preg_replace('/[^a-z0-9]+/i', ' ', $text);

        return trim(preg_replace('/\s+/', ' ', $text));
    }

    /**
     * @return array<int, string>
     */
    private function tokens(string $normalized): array
    {
        $stop = ['dan', 'atau', 'untuk', 'bagi', 'yang', 'di', 'ke', 'dari', 'pada', 'the', 'and'];
        $tokens = array_filter(explode(' ', $normalized), function ($token) use ($stop) {
            return strlen($token) >= 3 && ! in_array($token, $stop, true);
        });

        return array_values(array_unique($tokens));
    }

    private function classLevel(string $title): ?string
    {
        if (preg_match('/\bkelas\s*(xii|xi|x|10|11|12)\b/i', $title, $match)) {
            return match (strtolower($match[1])) {
                'x', '10' => 'x',
                'xi', '11' => 'xi',
                'xii', '12' => 'xii',
                default => null,
            };
        }

        return null;
    }

    private function volume(string $title): ?string
    {
        if (preg_match('/\bjilid\s*(\d+)\b/i', $title, $match)) {
            return $match[1];
        }

        if (preg_match('/\bvol\.?\s*(\d+)\b/i', $title, $match)) {
            return $match[1];
        }

        return null;
    }

    private function categoryHint(string $title): ?string
    {
        if (preg_match('/\((kuliner|perhotelan|pemasaran|usaha layanan wisata|manajemen perkantoran(?: dan layanan bisnis)?|akuntansi dan keuangan lembaga)\)/i', $title, $match)) {
            return $this->normalize($match[1]);
        }

        return null;
    }

    private function downloadCover(string $url, string $barcode): ?string
    {
        // Banyak situs penerbit memblokir hotlink (403) kecuali ada Referer
        // dari domain mereka sendiri, jadi kirim Referer sesuai origin URL.
        $origin = parse_url($url, PHP_URL_SCHEME) . '://' . parse_url($url, PHP_URL_HOST) . '/';

        try {
            $res = Http::withoutVerifying()
                ->timeout(25)
                ->withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/121.0 Safari/537.36',
                    'Accept' => 'image/avif,image/webp,image/png,image/jpeg,*/*',
                    'Referer' => $origin,
                ])
                ->get($url);
        } catch (\Throwable $e) {
            return null;
        }

        if (! $res->ok() || strlen($res->body()) < 2000) {
            return null;
        }

        $type = strtolower((string) $res->header('Content-Type'));
        $extension = match (true) {
            str_contains($type, 'png') => 'png',
            str_contains($type, 'webp') => 'webp',
            str_contains($type, 'gif') => 'gif',
            default => 'jpg',
        };

        $safeBarcode = preg_replace('/[^0-9A-Za-z._-]/', '_', $barcode) ?: 'buku';
        $dir = public_path('images/covers');
        File::ensureDirectoryExists($dir);

        $filename = $safeBarcode . '.' . $extension;

        if (File::put($dir . DIRECTORY_SEPARATOR . $filename, $res->body()) === false) {
            return null;
        }

        return 'images/covers/' . $filename;
    }
}
