<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Absensi pengunjung Perpustakaan SMK Negeri 1 Metro.">
    <title>Absen Pengunjung - Perpustakaan SMKN 1 Metro</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] },
                    colors: {
                        brand: {
                            50: '#eff8fc',
                            100: '#d9eef7',
                            200: '#b9dfed',
                            500: '#287f9e',
                            600: '#176b87',
                            700: '#15566e',
                            800: '#16475a',
                            900: '#102f43'
                        }
                    },
                    boxShadow: {
                        soft: '0 12px 35px rgba(15, 46, 67, .07)'
                    }
                }
            }
        };
    </script>

    <style>
        body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }
        html { scroll-behavior: smooth; }
        ::-webkit-scrollbar { width: 7px; height: 7px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: #b9dfed; border-radius: 99px; }
        :is(a, button, input, select):focus-visible { outline: 3px solid #38bdf8; outline-offset: 3px; }
        .hero-pattern {
            background-image: radial-gradient(rgba(255,255,255,.12) 1px, transparent 1px);
            background-size: 22px 22px;
        }
        .section-card {
            background: #fff;
            border: 1px solid #e7edf3;
            border-radius: 1.35rem;
            box-shadow: 0 12px 35px rgba(15, 46, 67, .055);
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
                animation-duration: .01ms !important;
            }
        }
    </style>
</head>

<body class="flex min-h-screen flex-col bg-[#f4f8fb] text-slate-800 antialiased">

    <!-- NAVBAR - disamakan dengan halaman Profil Perpustakaan -->
    <header class="sticky top-0 z-40 border-b border-slate-200/80 bg-white/90 backdrop-blur-xl">
        <div class="mx-auto flex h-[68px] max-w-7xl items-center justify-between gap-3 px-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-3 rounded-xl">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-brand-700 text-white shadow-lg shadow-brand-700/20">
                    <i data-lucide="library-big" class="h-5 w-5" aria-hidden="true"></i>
                </span>
                <span class="min-w-0 leading-tight">
                    <span class="block truncate text-sm font-extrabold tracking-tight text-slate-900 sm:text-base">Perpustakaan</span>
                    <span class="block truncate text-xs font-medium text-slate-500">SMK Negeri 1 Metro</span>
                </span>
            </a>

            <nav class="flex items-center gap-1.5 sm:gap-2" aria-label="Navigasi utama">
                <a href="{{ route('home') }}" class="hidden min-h-10 items-center gap-2 rounded-xl px-3 text-sm font-semibold text-slate-600 transition hover:bg-brand-50 hover:text-brand-700 sm:inline-flex">
                    <i data-lucide="house" class="h-4 w-4" aria-hidden="true"></i>
                    Beranda
                </a>
                <a href="{{ route('profil.perpustakaan') }}" class="inline-flex min-h-10 items-center gap-1.5 rounded-xl px-3 text-xs font-semibold text-slate-600 transition hover:bg-brand-50 hover:text-brand-700 sm:gap-2 sm:text-sm">
                    <i data-lucide="info" class="h-4 w-4" aria-hidden="true"></i>
                    Profil
                </a>
                <a href="{{ route('pinjam.cepat') }}" class="inline-flex min-h-10 items-center gap-1.5 rounded-xl bg-brand-700 px-3 text-xs font-bold text-white shadow-md shadow-brand-700/15 transition hover:-translate-y-0.5 hover:bg-brand-800 sm:gap-2 sm:px-4 sm:text-sm">
                    <i data-lucide="book-plus" class="h-4 w-4" aria-hidden="true"></i>
                    <span>Pinjam Buku</span>
                </a>
            </nav>
        </div>
    </header>

    <main class="mx-auto w-full max-w-7xl flex-1 px-4 py-7 sm:px-6 sm:py-9 lg:px-8">

        <!-- HERO / JUDUL HALAMAN -->
        <section class="relative mb-6 overflow-hidden rounded-[1.75rem] bg-brand-900 shadow-xl shadow-brand-900/10 sm:mb-7">
            <div class="absolute inset-0 bg-gradient-to-r from-[#0b263b]/95 via-[#103c55]/90 to-[#15566e]/75"></div>
            <div class="hero-pattern absolute inset-0 opacity-40"></div>
            <div class="relative flex flex-col gap-4 px-6 py-7 sm:px-9 sm:py-9">
                <span class="inline-flex w-fit items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3.5 py-2 text-xs font-bold tracking-wide text-sky-100 backdrop-blur-md">
                    <i data-lucide="user-round-check" class="h-4 w-4" aria-hidden="true"></i>
                    LAYANAN PENGUNJUNG
                </span>
                <div class="max-w-2xl">
                    <h1 class="text-2xl font-extrabold tracking-tight text-white sm:text-3xl lg:text-4xl">Absensi Pengunjung Perpustakaan</h1>
                    <p class="mt-3 text-sm leading-7 text-sky-100 sm:text-base">
                        Silakan isi daftar hadir sebelum membaca, belajar, atau meminjam buku di Perpustakaan SMK Negeri 1 Metro.
                    </p>
                </div>
            </div>
        </section>

        <!-- FORM DAN DAFTAR PENGUNJUNG -->
        <div class="grid grid-cols-1 items-start gap-5 lg:grid-cols-2 lg:gap-6">

            <!-- FORM ABSENSI -->
            <section class="section-card p-5 sm:p-7 lg:order-2">
                <div class="flex items-start gap-3">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-brand-50 text-brand-700">
                        <i data-lucide="user-check" class="h-5 w-5" aria-hidden="true"></i>
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-bold uppercase tracking-[.16em] text-brand-600">Formulir Kunjungan</p>
                        <h2 class="mt-1 text-lg font-extrabold tracking-tight text-slate-900 sm:text-xl">Absen Masuk Perpustakaan</h2>
                        <p class="mt-1 text-sm leading-6 text-slate-500">Isi data diri dan keperluan kunjungan.</p>
                    </div>
                </div>

                @if(session('success'))
                    <p role="status" class="mt-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800">{{ session('success') }}</p>
                @endif
                @if($errors->any())
                    <p role="alert" class="mt-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-semibold text-rose-700">{{ $errors->first() }}</p>
                @endif

                <form action="{{ route('pengunjung.store') }}" method="POST" class="mt-6 space-y-4">
                    @csrf

                    <div>
                        <label for="nama_pengunjung" class="mb-1.5 block text-[13px] font-bold text-slate-700">Nama Lengkap</label>
                        <div class="relative">
                            <i data-lucide="user" class="absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" aria-hidden="true"></i>
                            <input type="text" id="nama_pengunjung" name="nama_pengunjung"
                                   value="{{ old('nama_pengunjung') }}" list="daftar-siswa-datalist"
                                   required placeholder="Ketik atau pilih nama" autocomplete="off"
                                   oninput="isiKelas(this.value)"
                                   class="h-12 w-full rounded-xl border border-slate-300 bg-white pl-10 pr-3 text-base text-slate-800 transition focus:border-brand-600 focus:ring-2 focus:ring-brand-100 sm:text-sm">
                            <datalist id="daftar-siswa-datalist">
                                @foreach($siswaList as $s)
                                    <option value="{{ $s->nama_lengkap }}" data-kelas="{{ $s->kelas_jabatan }}"></option>
                                @endforeach
                            </datalist>
                        </div>
                    </div>

                    <div>
                        <label for="kelas_jabatan" class="mb-1.5 block text-[13px] font-bold text-slate-700">Kelas / Jabatan</label>
                        <div class="relative">
                            <i data-lucide="graduation-cap" class="absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" aria-hidden="true"></i>
                            <input type="text" id="kelas_jabatan" name="kelas_jabatan"
                                   value="{{ old('kelas_jabatan') }}" readonly placeholder="Terisi otomatis"
                                   class="h-12 w-full rounded-xl border border-slate-200 bg-slate-50 pl-10 pr-3 text-base text-slate-700 sm:text-sm">
                        </div>
                    </div>

                    <div>
                        <label for="keperluan" class="mb-1.5 block text-[13px] font-bold text-slate-700">Keperluan Kunjungan</label>
                        <div class="relative">
                            <i data-lucide="book-open" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" aria-hidden="true"></i>
                            <select id="keperluan" name="keperluan" required
                                    class="h-12 w-full cursor-pointer appearance-none rounded-xl border border-slate-300 bg-white pl-10 pr-10 text-base text-slate-800 transition focus:border-brand-600 focus:ring-2 focus:ring-brand-100 sm:text-sm">
                                @foreach(['Baca di Tempat', 'Pinjam Buku', 'Kembalikan Buku', 'Wi-Fi / Tugas'] as $opsi)
                                    <option value="{{ $opsi }}" @if(old('keperluan') === $opsi) selected @endif>{{ $opsi }}</option>
                                @endforeach
                            </select>
                            <i data-lucide="chevron-down" class="pointer-events-none absolute right-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" aria-hidden="true"></i>
                        </div>
                    </div>

                    <button type="submit" class="flex h-12 w-full items-center justify-center gap-2 rounded-xl bg-brand-700 text-sm font-bold text-white shadow-md shadow-brand-700/15 transition hover:-translate-y-0.5 hover:bg-brand-800">
                        <i data-lucide="check-circle" class="h-4 w-4" aria-hidden="true"></i>
                        <span>Catat Kehadiran</span>
                    </button>
                </form>
            </section>

            <!-- DAFTAR PENGUNJUNG HARI INI -->
            <section class="section-card overflow-hidden lg:order-1">
                <div class="flex items-start gap-3 border-b border-slate-100 px-5 pb-5 pt-5 sm:px-7 sm:pt-7">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-brand-50 text-brand-700">
                        <i data-lucide="users-round" class="h-5 w-5" aria-hidden="true"></i>
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-bold uppercase tracking-[.16em] text-brand-600">Rekap Kunjungan</p>
                        <h2 class="mt-1 text-lg font-extrabold tracking-tight text-slate-900 sm:text-xl">Pengunjung Hari Ini</h2>
                        <p class="mt-1 text-sm text-slate-500">Daftar kehadiran perpustakaan.</p>
                    </div>
                    <span class="inline-flex h-9 min-w-9 shrink-0 items-center justify-center rounded-full bg-brand-700 px-3 text-sm font-extrabold tabular-nums text-white">{{ $kunjunganHariIni->count() }}</span>
                </div>

                <ul id="daftar-hadir" class="max-h-[390px] divide-y divide-slate-100 overflow-y-auto">
                    @forelse($kunjunganHariIni as $k)
                        <li class="flex items-center gap-3 px-5 py-3.5 sm:px-7">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-brand-100 text-sm font-bold text-brand-800">{{ strtoupper(substr($k->nama_pengunjung, 0, 1)) }}</span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-bold leading-5 text-slate-800">{{ $k->nama_pengunjung }}</p>
                                <p class="truncate text-xs leading-5 text-slate-500">{{ $k->kelas_jabatan ?: 'Umum' }} &bull; {{ $k->keperluan }}</p>
                            </div>
                            @if($k->created_at)
                                <time class="shrink-0 text-xs font-semibold tabular-nums text-slate-500">{{ $k->created_at->copy()->timezone('Asia/Jakarta')->format('H:i') }}</time>
                            @endif
                        </li>
                    @empty
                        <li class="px-5 py-12 text-center text-sm text-slate-500">
                            <i data-lucide="clipboard-list" class="mx-auto mb-3 h-8 w-8 text-slate-300" aria-hidden="true"></i>
                            Belum ada pengunjung hari ini.
                        </li>
                    @endforelse
                </ul>
            </section>
        </div>
    </main>

    <!-- FOOTER - senada dengan halaman Profil -->
    <footer class="mt-auto border-t border-slate-200 bg-white">
        <div class="mx-auto flex max-w-7xl flex-col gap-4 px-4 py-7 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-50 text-brand-700">
                    <i data-lucide="library-big" class="h-5 w-5" aria-hidden="true"></i>
                </span>
                <div>
                    <p class="text-sm font-extrabold text-slate-800">Perpustakaan SMK Negeri 1 Metro</p>
                    <p class="mt-0.5 text-xs text-slate-500">&copy; {{ date('Y') }} · Jl. Kemiri 15A Metro, Lampung.</p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-x-5 gap-y-2 text-sm font-semibold text-slate-500">
                <a href="{{ route('home') }}" class="transition hover:text-brand-700">Beranda</a>
                <a href="{{ route('pengunjung.index') }}" class="transition hover:text-brand-700">Absen</a>
                <a href="{{ route('pinjam.cepat') }}" class="transition hover:text-brand-700">Pinjam Buku</a>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            lucide.createIcons();

            // Isi kelas otomatis jika nama yang diketik cocok dengan data siswa.
            const namaInput = document.getElementById('nama_pengunjung');
            if (namaInput && namaInput.value) isiKelas(namaInput.value);
        });

        function isiKelas(nama) {
            const cari = nama.trim().toLowerCase();
            const pilihan = Array.from(document.querySelectorAll('#daftar-siswa-datalist option'))
                .find(o => o.value.toLowerCase() === cari);
            document.getElementById('kelas_jabatan').value = pilihan ? pilihan.dataset.kelas : '';
        }

        // Daftar hadir bergulir otomatis; berhenti sementara saat disentuh/diarahkan kursor.
        (function () {
            const daftar = document.getElementById('daftar-hadir');
            if (!daftar || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

            const KECEPATAN = 25;
            let posisi = 0;
            let sebelumnya = null;
            let jedaSampai = performance.now() + 1500;
            let disentuh = false;

            const tahan = () => { disentuh = true; };
            const lanjut = () => {
                disentuh = false;
                jedaSampai = performance.now() + 2000;
            };

            daftar.addEventListener('mouseenter', tahan);
            daftar.addEventListener('mouseleave', lanjut);
            daftar.addEventListener('touchstart', tahan, { passive: true });
            daftar.addEventListener('touchend', lanjut);
            daftar.addEventListener('touchcancel', lanjut);

            function gerak(waktu) {
                const selisih = sebelumnya === null ? 0 : Math.min(waktu - sebelumnya, 100);
                sebelumnya = waktu;
                const batas = daftar.scrollHeight - daftar.clientHeight;

                if (disentuh || waktu < jedaSampai) {
                    posisi = daftar.scrollTop;
                } else if (batas > 0) {
                    if (posisi >= batas) {
                        posisi = 0;
                        daftar.scrollTop = 0;
                        jedaSampai = waktu + 1500;
                    } else {
                        posisi = Math.min(posisi + KECEPATAN * selisih / 1000, batas);
                        daftar.scrollTop = posisi;
                        if (posisi >= batas) jedaSampai = waktu + 2000;
                    }
                }
                requestAnimationFrame(gerak);
            }

            requestAnimationFrame(gerak);
        })();
    </script>
</body>
</html>


