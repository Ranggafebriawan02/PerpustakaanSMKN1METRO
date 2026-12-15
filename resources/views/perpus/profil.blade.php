<DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="description" content="Profil, visi misi, struktur pengelola, aturan layanan, dan tata tertib Perpustakaan SMK Negeri 1 Metro.">
    <title>Profil Perpustakaan - SMKN 1 Metro</title>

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
        :is(a, button):focus-visible { outline: 3px solid #38bdf8; outline-offset: 3px; }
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

<body class="min-h-screen bg-[#f4f8fb] text-slate-800 antialiased">

    <!-- NAVBAR -->
    <header class="sticky top-0 z-40 border-b border-slate-200/80 bg-white/90 backdrop-blur-xl">
        <div class="mx-auto flex h-[ა68px] max-w-7xl items-center justify-between gap-3 px-4 sm:px-6 lg:px-8" style="height:68px">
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
                <a href="{{ route('pengunjung.index') }}" class="inline-flex min-h-10 items-center gap-1.5 rounded-xl px-3 text-xs font-semibold text-slate-600 transition hover:bg-brand-50 hover:text-brand-700 sm:gap-2 sm:text-sm">
                    <i data-lucide="user-check" class="h-4 w-4" aria-hidden="true"></i>
                    Absen
                </a>
                <a href="{{ route('pinjam.cepat') }}" class="inline-flex min-h-10 items-center gap-1.5 rounded-xl bg-brand-700 px-3 text-xs font-bold text-white shadow-md shadow-brand-700/15 transition hover:-translate-y-0.5 hover:bg-brand-800 sm:gap-2 sm:px-4 sm:text-sm">
                    <i data-lucide="book-plus" class="h-4 w-4" aria-hidden="true"></i>
                    <span class="hidden xs:inline">Pinjam Buku</span>
                    <span class="xs:hidden">Pinjam</span>
                </a>
            </nav>
        </div>
    </header>

    <main>
        <!-- HERO -->
        <section class="px-4 pb-8 pt-5 sm:px-6 sm:pt-8 lg:px-8">
            <div class="relative mx-auto max-w-7xl overflow-hidden rounded-[1.75rem] bg-brand-900 shadow-2xl shadow-brand-900/15">
                <img src="{{ asset('images/sekolah.jpg') }}" alt="Lingkungan SMK Negeri 1 Metro"
                     class="absolute inset-0 h-full w-full object-cover object-center">
                <div class="absolute inset-0 bg-gradient-to-r from-[#0b263b]/95 via-[#103c55]/85 to-[#15566e]/65"></div>
                <div class="hero-pattern absolute inset-0 opacity-40"></div>

                <div class="relative grid gap-8 px-6 py-10 sm:px-10 sm:py-14 lg:grid-cols-[1.2fr_.8fr] lg:items-end lg:px-14 lg:py-16">
                    <div class="max-w-3xl">
                        <span class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3.5 py-2 text-xs font-bold tracking-wide text-sky-100 backdrop-blur-md">
                            <i data-lucide="sparkles" class="h-4 w-4" aria-hidden="true"></i>
                            PROFIL &amp; LAYANAN
                        </span>
                        <h1 class="mt-5 text-3xl font-extrabold leading-tight tracking-tight text-white sm:text-4xl lg:text-5xl">
                            Mengenal Lebih Dekat
                            <span class="mt-1 block text-sky-200">Perpustakaan SMK Negeri 1 Metro</span>
                        </h1>
                        <p class="mt-5 max-w-2xl text-sm leading-7 text-slate-100 sm:text-base">
                            Berdiri sejak 1 Agustus 1965 (semula SMEA Negeri 1 Metro). Melayani pemustaka dengan sistem terbuka, klasifikasi DDC (Dewey Decimal Classification), serta dukungan pengadaan buku Dana BOS.
                        </p>
                        <div class="mt-7 flex flex-wrap gap-3">
                            <a href="{{ route('pinjam.cepat') }}" class="inline-flex min-h-11 items-center gap-2 rounded-xl bg-white px-5 text-sm font-bold text-brand-800 shadow-lg transition hover:-translate-y-0.5 hover:bg-sky-50">
                                <i data-lucide="book-open" class="h-4 w-4" aria-hidden="true"></i>
                                Mulai Pinjam Buku
                            </a>
                            <a href="{{ route('pengunjung.index') }}" class="inline-flex min-h-11 items-center gap-2 rounded-xl border border-white/30 bg-white/10 px-5 text-sm font-bold text-white backdrop-blur transition hover:bg-white/20">
                                <i data-lucide="user-round-check" class="h-4 w-4" aria-hidden="true"></i>
                                Absen Kunjungan
                            </a>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div class="rounded-2xl border border-white/15 bg-white/10 p-4 backdrop-blur-md sm:p-5">
                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-white/15 text-sky-100">
                                <i data-lucide="book-open" class="h-5 w-5" aria-hidden="true"></i>
                            </span>
                            <p class="mt-4 text-2xl font-extrabold tabular-nums text-white sm:text-3xl">{{ number_format($totalJudul) }}</p>
                            <p class="mt-1 text-xs font-semibold text-sky-100 sm:text-sm">Judul di Sistem</p>
                        </div>
                        <div class="rounded-2xl border border-white/15 bg-white/10 p-4 backdrop-blur-md sm:p-5">
                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-white/15 text-sky-100">
                                <i data-lucide="layers-3" class="h-5 w-5" aria-hidden="true"></i>
                            </span>
                            <p class="mt-4 text-2xl font-extrabold tabular-nums text-white sm:text-3xl">{{ number_format($totalEksemplar) }}</p>
                            <p class="mt-1 text-xs font-semibold text-sky-100 sm:text-sm">Eksemplar di Sistem</p>
                        </div>
                        <div class="rounded-2xl border border-white/15 bg-white/10 p-4 backdrop-blur-md sm:p-5">
                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-white/15 text-sky-100">
                                <i data-lucide="calendar-days" class="h-5 w-5" aria-hidden="true"></i>
                            </span>
                            <p class="mt-4 text-2xl font-extrabold tabular-nums text-white sm:text-3xl">{{ $pengaturan->lama_pinjam_hari ?? 7 }} <span class="text-sm font-bold text-sky-100">Hari</span></p>
                            <p class="mt-1 text-xs font-semibold text-sky-100 sm:text-sm">Lama Pinjam</p>
                        </div>
                        <div class="rounded-2xl border border-white/15 bg-white/10 p-4 backdrop-blur-md sm:p-5">
                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-white/15 text-sky-100">
                                <i data-lucide="clock-3" class="h-5 w-5" aria-hidden="true"></i>
                            </span>
                            <p class="mt-4 text-lg font-extrabold tabular-nums text-white sm:text-xl">{{ $pengaturan->jam_layanan ?? '07.00 - 15.30' }}</p>
                            <p class="mt-1 text-xs font-semibold text-sky-100 sm:text-sm">Jam Layanan</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div class="mx-auto max-w-7xl space-y-6 px-4 pb-12 sm:space-y-7 sm:px-6 lg:px-8">

            <!-- VISI & MISI -->
            <section class="section-card p-5 sm:p-8">
                <div class="flex items-start gap-3">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-brand-50 text-brand-700">
                        <i data-lucide="target" class="h-5 w-5" aria-hidden="true"></i>
                    </span>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[.16em] text-brand-600">Arah Perpustakaan</p>
                        <h2 class="mt-1 text-xl font-extrabold tracking-tight text-slate-900 sm:text-2xl">Visi &amp; Misi</h2>
                        <p class="mt-1 text-sm text-slate-500">Arah dan komitmen layanan perpustakaan.</p>
                    </div>
                </div>

                <div class="mt-6 grid gap-4 md:grid-cols-2">
                    <article class="rounded-2xl border border-brand-100 bg-gradient-to-br from-brand-50 to-white p-5 sm:p-6">
                        <div class="flex items-center gap-2 text-sm font-extrabold text-brand-800">
                            <i data-lucide="eye" class="h-4 w-4" aria-hidden="true"></i>
                            Visi
                        </div>
                        <p class="mt-3 text-sm leading-7 text-slate-700">Mewujudkan Perpustakaan Sekolah yang Unggul dengan Landasan Imtaq dan Iptek.</p>
                    </article>
                    <article class="rounded-2xl border border-sky-100 bg-gradient-to-br from-sky-50 to-white p-5 sm:p-6">
                        <div class="flex items-center gap-2 text-sm font-extrabold text-sky-800">
                            <i data-lucide="compass" class="h-4 w-4" aria-hidden="true"></i>
                            Misi
                        </div>
                        <p class="mt-3 text-sm leading-7 text-slate-700">Menciptakan perpustakaan yang nyaman atas kebutuhan peserta didik agar menjadi peserta didik yang beriman dan bertaqwa dengan berbekal ilmu pengetahuan, keterampilan, dan teknologi.</p>
                    </article>
                </div>
            </section>

            <!-- STRUKTUR PENGELOLA -->
            <section class="section-card p-5 sm:p-8">
                <div class="flex items-start gap-3">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-700">
                        <i data-lucide="users-round" class="h-5 w-5" aria-hidden="true"></i>
                    </span>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[.16em] text-indigo-600">Sumber Daya</p>
                        <h2 class="mt-1 text-xl font-extrabold tracking-tight text-slate-900 sm:text-2xl">Struktur Pengelola Perpustakaan</h2>
                        <p class="mt-1 text-sm text-slate-500">Tim yang mengelola layanan dan koleksi.</p>
                    </div>
                </div>

                @php
                    $pengelola = [
                        ['nama' => 'Fahrisya, S.Pd.', 'peran' => 'Kepala Sekolah (Penanggung Jawab)', 'icon' => 'landmark', 'warna' => 'bg-sky-100 text-sky-700'],
                        ['nama' => $pengaturan->kepala_perpustakaan ?? 'Jarwoto, S.Pd.', 'peran' => 'Kepala Perpustakaan (S1)', 'icon' => 'book-marked', 'warna' => 'bg-indigo-100 text-indigo-700'],
                        ['nama' => 'Iswahyudi, S.IP.', 'peran' => 'Pustakawan (Pengadaan, Pengolahan, Penyusunan)', 'icon' => 'library', 'warna' => 'bg-teal-100 text-teal-700'],
                        ['nama' => 'Latif Fadilatul L.', 'peran' => 'Staff Tata Usaha (Sirkulasi, Rujukan, Layanan Membaca)', 'icon' => 'clipboard-list', 'warna' => 'bg-amber-100 text-amber-700'],
                    ];
                @endphp

                <div class="mt-6 grid gap-3 sm:grid-cols-2">
                    @foreach($pengelola as $orang)
                        <article class="group flex items-start gap-4 rounded-2xl border border-slate-200 bg-white p-4 transition hover:-translate-y-0.5 hover:border-brand-200 hover:shadow-soft sm:p-5">
                            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl {{ $orang['warna'] }}">
                                <i data-lucide="{{ $orang['icon'] }}" class="h-5 w-5" aria-hidden="true"></i>
                            </span>
                            <div class="min-w-0 pt-0.5">
                                <p class="font-extrabold text-slate-900">{{ $orang['nama'] }}</p>
                                <p class="mt-1 text-sm leading-6 text-slate-500">{{ $orang['peran'] }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>

            <!-- ATURAN LAYANAN & PRESTASI -->
            <section class="section-card p-5 sm:p-8">
                <div class="flex items-start gap-3">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-amber-50 text-amber-700">
                        <i data-lucide="badge-check" class="h-5 w-5" aria-hidden="true"></i>
                    </span>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[.16em] text-amber-600">Informasi Penting</p>
                        <h2 class="mt-1 text-xl font-extrabold tracking-tight text-slate-900 sm:text-2xl">Aturan Layanan &amp; Prestasi</h2>
                        <p class="mt-1 text-sm text-slate-500">Ketentuan peminjaman dan capaian perpustakaan.</p>
                    </div>
                </div>

                <div class="mt-6 grid gap-4 lg:grid-cols-2">
                    <article class="rounded-2xl border border-slate-200 p-5 sm:p-6">
                        <h3 class="flex items-center gap-2 font-extrabold text-slate-900">
                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-50 text-brand-700">
                                <i data-lucide="book-check" class="h-5 w-5" aria-hidden="true"></i>
                            </span>
                            Ketentuan Peminjaman
                        </h3>
                        <ul class="mt-5 space-y-4 text-sm leading-6 text-slate-600">
                            <li class="flex gap-3">
                                <i data-lucide="check-circle-2" class="mt-0.5 h-5 w-5 shrink-0 text-brand-600" aria-hidden="true"></i>
                                <span>Pinjaman mingguan ({{ $pengaturan->lama_pinjam_hari ?? 7 }} hari): maks. 1 eksemplar.</span>
                            </li>
                            <li class="flex gap-3">
                                <i data-lucide="check-circle-2" class="mt-0.5 h-5 w-5 shrink-0 text-brand-600" aria-hidden="true"></i>
                                <span>Pinjaman sementara (1 hari / jam pelajaran): maks. 2 eksemplar.</span>
                            </li>
                            <li class="flex gap-3">
                                <i data-lucide="check-circle-2" class="mt-0.5 h-5 w-5 shrink-0 text-brand-600" aria-hidden="true"></i>
                                <span>Keterlambatan dikenakan denda Rp 200 per hari sesuai tata tertib sekolah.</span>
                            </li>
                        </ul>
                    </article>

                    <article class="rounded-2xl border border-amber-200 bg-amber-50/50 p-5 sm:p-6">
                        <h3 class="flex items-center gap-2 font-extrabold text-amber-900">
                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                                <i data-lucide="trophy" class="h-5 w-5" aria-hidden="true"></i>
                            </span>
                            Prestasi Perpustakaan
                        </h3>
                        <ul class="mt-5 space-y-4 text-sm leading-6 text-slate-700">
                            @foreach([
                                'Juara I Lomba Perpustakaan Sekolah Tingkat Provinsi Lampung (2019)',
                                'Juara I Lomba Lapak Baca Kategori Umum Tingkat Kotamadya (2019)',
                                'Juara II Lomba Lapak Baca Kategori Umum Tingkat Kotamadya (2018)',
                                'Juara III Lomba Perpustakaan TK SLTA se-Provinsi Lampung (1994/1995)',
                            ] as $prestasi)
                                <li class="flex gap-3">
                                    <i data-lucide="medal" class="mt-0.5 h-5 w-5 shrink-0 text-amber-600" aria-hidden="true"></i>
                                    <span>{{ $prestasi }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </article>
                </div>
            </section>

            <!-- TATA TERTIB -->
            <section class="section-card p-5 sm:p-8">
                <div class="flex items-start gap-3">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-rose-50 text-rose-700">
                        <i data-lucide="shield-check" class="h-5 w-5" aria-hidden="true"></i>
                    </span>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[.16em] text-rose-600">Panduan Pengunjung</p>
                        <h2 class="mt-1 text-xl font-extrabold tracking-tight text-slate-900 sm:text-2xl">Tata Tertib Perpustakaan</h2>
                        <p class="mt-1 text-sm text-slate-500">Aturan bersama agar layanan tetap nyaman.</p>
                    </div>
                </div>

                @php
                    $tataTertib = [
                        'Siswa wajib berpakaian rapi sesuai ketentuan sekolah.',
                        'Siswa wajib bertingkah laku sopan sesuai norma agama.',
                        'Siswa yang membawa tas wajib meletakkannya di tempat yang tersedia.',
                        'Siswa wajib mengisi buku pengunjung saat masuk perpustakaan.',
                        'Peminjaman buku dilayani dengan kartu perpustakaan sesuai nama siswa.',
                        'Batas peminjaman reguler adalah 7 hari; keterlambatan dikenakan denda Rp 200 per hari.',
                        'Layanan peminjaman reguler dilayani pada istirahat pertama dan istirahat kedua.',
                        'Setiap pengembalian buku harus dalam keadaan rapi dan baik.',
                        'Kartu pustaka hanya berlaku untuk satu siswa sesuai nama yang tertera.',
                        'Dilarang mengotori atau merusak fasilitas yang ada di perpustakaan.',
                        'Anggota yang melanggar tata tertib dapat dicabut hak keanggotaannya.',
                    ];
                @endphp

                <ol class="mt-6 grid gap-3 md:grid-cols-2">
                    @foreach($tataTertib as $aturan)
                        <li class="flex items-start gap-3 rounded-2xl border border-slate-100 bg-slate-50/80 p-4 transition hover:border-brand-100 hover:bg-brand-50/50">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-brand-100 text-xs font-extrabold tabular-nums text-brand-800">
                                {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                            </span>
                            <span class="pt-0.5 text-sm leading-6 text-slate-700">{{ $aturan }}</span>
                        </li>
                    @endforeach
                </ol>
            </section>

            <!-- CTA -->
            <section class="relative overflow-hidden rounded-[1.5rem] bg-gradient-to-r from-brand-800 via-brand-700 to-[#287f9e] p-6 text-white shadow-xl shadow-brand-900/10 sm:p-9">
                <div class="hero-pattern absolute inset-0 opacity-30"></div>
                <div class="relative flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
                    <div class="max-w-xl">
                        <span class="text-xs font-bold uppercase tracking-[.18em] text-sky-200">Jelajahi Perpustakaan</span>
                        <h2 class="mt-2 text-2xl font-extrabold tracking-tight sm:text-3xl">Siap membaca hari ini?</h2>
                        <p class="mt-2 text-sm leading-6 text-sky-100">Isi absen kunjungan atau langsung pinjam buku untuk jam pelajaran.</p>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('pengunjung.index') }}" class="inline-flex min-h-11 items-center gap-2 rounded-xl border border-white/30 bg-white/10 px-4 text-sm font-bold text-white transition hover:bg-white/20">
                            <i data-lucide="user-check" class="h-4 w-4" aria-hidden="true"></i>
                            Absen Kunjungan
                        </a>
                        <a href="{{ route('pinjam.cepat') }}" class="inline-flex min-h-11 items-center gap-2 rounded-xl bg-white px-4 text-sm font-bold text-brand-800 transition hover:-translate-y-0.5 hover:bg-sky-50">
                            <i data-lucide="book-plus" class="h-4 w-4" aria-hidden="true"></i>
                            Pinjam Buku
                        </a>
                    </div>
                </div>
            </section>
        </div>
    </main>

    <!-- FOOTER -->
    <footer class="border-t border-slate-200 bg-white">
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
        lucide.createIcons();
    </script>
</body>
</html>
'''

