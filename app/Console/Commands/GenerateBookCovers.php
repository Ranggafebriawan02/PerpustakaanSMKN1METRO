<?php

namespace App\Console\Commands;

use App\Models\Buku;
use App\Support\CoverArt;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class GenerateBookCovers extends Command
{
    protected $signature = 'buku:generate-covers
        {--force : Tulis ulang sampul yang sudah ada}
        {--all : Buat untuk semua buku, termasuk yang sudah punya sampul asli}';

    protected $description = 'Buat sampul buku unik (SVG) untuk buku yang belum memiliki gambar sampul';

    public function handle(): int
    {
        $query = Buku::query();

        if (! $this->option('all')) {
            $query->where(function ($q) {
                $q->whereNull('cover_img')->orWhere('cover_img', '');
            });
        }

        $books = $query->orderBy('id_buku')->get();

        if ($books->isEmpty()) {
            $this->info('Semua buku sudah memiliki sampul.');

            return self::SUCCESS;
        }

        $dir = public_path('images/covers/generated');
        File::ensureDirectoryExists($dir);

        $created = 0;
        $skipped = 0;

        foreach ($books as $buku) {
            $path = $dir . DIRECTORY_SEPARATOR . $buku->id_buku . '.svg';

            if (File::exists($path) && ! $this->option('force')) {
                $skipped++;
                continue;
            }

            File::put($path, CoverArt::render($buku));
            $created++;
        }

        $this->info("Sampul dibuat: {$created}, dilewati (sudah ada): {$skipped}.");
        $this->line('Lokasi: public/images/covers/generated');

        return self::SUCCESS;
    }
}
