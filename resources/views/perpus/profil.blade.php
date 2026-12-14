<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <meta name="description" content="Profil, visi misi, struktur pengelola, aturan layanan, dan tata tertib Perpustakaan SMK Negeri 1 Metro.">
  <title>Profil Perpustakaan - SMKN 1 Metro</title>

  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Google Fonts: Plus Jakarta Sans -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <!-- Lucide Icons -->
  <script src="https://unpkg.com/lucide@latest"></script>

  <script>
    tailwind.config = {
      theme: { extend: { fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] } } }
    }
  </script>
  <style>
    body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }
    ::-webkit-scrollbar { width: 6px; height: 6px; }
    ::-webkit-scrollbar-track { background: transparent; }
    ::-webkit-scrollbar-thumb { background: #bae6fd; border-radius: 4px; }
    :is(a, button):focus-visible { outline: 2px solid #0369a1; outline-offset: 2px; }
    @media (prefers-reduced-motion: reduce) {
      *, *::before, *::after { transition: none !important; animation: none !important; }
    }
  </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen">

  <!-- Latar foto sekolah + overlay (khusus desktop) -->
  <div class="hidden lg:block pointer-events-none fixed inset-0 overflow-hidden -z-0">
    <img src="{{ asset('images/sekolah.jpg') }}" alt="" class="w-full h-full object-cover object-center" />
    <div class="absolute inset-0 bg-gradient-to-br from-slate-950/85 via-slate-900/70 to-sky-950/75"></div>
  </div>

  <!-- ================= NAVBAR ================= -->
  <header class="sticky top-0 z-40 bg-white/90 lg:bg-slate-950/45 backdrop-blur-md border-b border-slate-200 lg:border-white/10">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-3">
      <a href="{{ route('home') }}" class="flex items-center gap-3 min-w-0 rounded-xl">
        <span class="w-10 h-10 rounded-xl bg-sky-700 text-white flex items-center justify-center flex-shrink-0">
          <i data-lucide="library-big" class="w-5 h-5" aria-hidden="true"></i>
        </span>
        <span class="leading-tight min-w-0">
          <span class="block font-extrabold text-slate-900 lg:text-white tracking-tight truncate">Perpustakaan</span>
          <span class="block text-xs text-slate-600 lg:text-sky-200 font-medium truncate">SMK Negeri 1 Metro</span>
        </span>
      </a>

      <nav class="flex items-center gap-1.5 sm:gap-2" aria-label="Navigasi utama">
        <a href="{{ route('home') }}" class="hidden sm:inline-flex min-h-[44px] items-center gap-1.5 px-3 rounded-xl text-xs sm:text-sm font-bold border border-slate-200 lg:border-white/25 bg-white lg:bg-white/10 text-slate-700 lg:text-white hover:bg-sky-50 lg:hover:bg-white/20 transition-colors">
          <i data-lucide="home" class="w-4 h-4" aria-hidden="true"></i>
          <span>Beranda</span>
        </a>
        <a href="{{ route('pengunjung.index') }}" class="inline-flex min-h-[44px] items-center gap-1.5 px-3 rounded-xl text-xs sm:text-sm font-bold border border-slate-200 lg:border-white/25 bg-white lg:bg-white/10 text-slate-700 lg:text-white hover:bg-sky-50 lg:hover:bg-white/20 transition-colors">
          <i data-lucide="user-check" class="w-4 h-4" aria-hidden="true"></i>
          <span>Absen</span>
        </a>
        <a href="{{ route('pinjam.cepat') }}" class="inline-flex min-h-[44px] items-center gap-1.5 px-3 sm:px-4 rounded-xl text-xs sm:text-sm font-bold bg-sky-700 text-white hover:bg-sky-800 transition-colors shadow-sm">
          <i data-lucide="book-plus" class="w-4 h-4" aria-hidden="true"></i>
          <span>Pinjam Buku</span>
        </a>
      </nav>
    </div>
  </header>

  <main class="relative z-10">

    <!-- ================= HERO ================= -->
    <section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 sm:pt-10 lg:pt-14 pb-6 lg:pb-8">
      <span class="inline-flex items-center gap-2 text-xs font-bold text-sky-800 lg:text-sky-100 bg-sky-100 lg:bg-sky-900/50 px-3 py-1.5 rounded-full border border-sky-200 lg:border-sky-400/30">
        <i data-lucide="sparkles" class="w-3.5 h-3.5" aria-hidden="true"></i>
        Profil &amp; Layanan
      </span>

      <h1 class="mt-4 text-2xl sm:text-3xl lg:text-4xl font-extrabold tracking-tight text-slate-900 lg:text-white leading-tight drop-shadow-sm">
        Profil Perpustakaan<br class="hidden sm:block">
        <span class="text-sky-700 lg:text-sky-300">SMK Negeri 1 Metro</span>
      </h1>

      <p class="mt-3 max-w-3xl text-sm sm:text-base leading-relaxed text-slate-600 lg:text-slate-100">
        Berdiri sejak 1 Agustus 1965 (semula SMEA Negeri 1 Metro). Melayani pemustaka dengan sistem terbuka, klasifikasi DDC (Dewey Decimal Classification), serta dukungan pengadaan buku Dana BOS.
      </p>

      <!-- Statistik ringkas -->
      <div class="mt-7 grid grid-cols-2 lg:grid-cols-4 gap-3">
        <div class="rounded-2xl border border-slate-200 lg:border-white/15 bg-white lg:bg-white/10 p-4 shadow-sm lg:backdrop-blur-sm">
          <div class="flex items-center gap-2 text-slate-500 lg:text-sky-200 text-[11px] font-bold uppercase tracking-wide">
            <i data-lucide="book-open" class="w-4 h-4" aria-hidden="true"></i>
            Judul di Sistem
          </div>
          <p class="mt-2 text-2xl sm:text-3xl font-extrabold text-slate-900 lg:text-white tabular-nums">{{ number_format($totalJudul) }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 lg:border-white/15 bg-white lg:bg-white/10 p-4 shadow-sm lg:backdrop-blur-sm">
          <div class="flex items-center gap-2 text-slate-500 lg:text-sky-200 text-[11px] font-bold uppercase tracking-wide">
            <i data-lucide="layers" class="w-4 h-4" aria-hidden="true"></i>
            Eksemplar di Sistem
          </div>
          <p class="mt-2 text-2xl sm:text-3xl font-extrabold text-slate-900 lg:text-white tabular-nums">{{ number_format($totalEksemplar) }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 lg:border-white/15 bg-white lg:bg-white/10 p-4 shadow-sm lg:backdrop-blur-sm">
          <div class="flex items-center gap-2 text-slate-500 lg:text-sky-200 text-[11px] font-bold uppercase tracking-wide">
            <i data-lucide="calendar-days" class="w-4 h-4" aria-hidden="true"></i>
            Pinjam Mingguan
          </div>
          <p class="mt-2 text-2xl sm:text-3xl font-extrabold text-slate-900 lg:text-white tabular-nums">{{ $pengaturan->lama_pinjam_hari ?? 7 }} <span class="text-sm font-bold text-slate-500 lg:text-sky-200">Hari</span></p>
        </div>
        <div class="rounded-2xl border border-slate-200 lg:border-white/15 bg-white lg:bg-white/10 p-4 shadow-sm lg:backdrop-blur-sm">
          <div class="flex items-center gap-2 text-slate-500 lg:text-sky-200 text-[11px] font-bold uppercase tracking-wide">
            <i data-lucide="clock" class="w-4 h-4" aria-hidden="true"></i>
            Jam Layanan
          </div>
          <p class="mt-2 text-lg sm:text-2xl font-extrabold text-slate-900 lg:text-white tabular-nums">{{ $pengaturan->jam_layanan ?? '07.00 - 15.30' }}</p>
        </div>
      </div>
    </section>

    <!-- ================= KARTU KONTEN ================= -->
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pb-12 space-y-5">

      <!-- Visi & Misi -->
      <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 sm:p-7">
        <div class="flex items-start gap-3">
          <span class="w-11 h-11 rounded-xl bg-sky-100 text-sky-700 flex items-center justify-center flex-shrink-0">
            <i data-lucide="target" class="w-5 h-5" aria-hidden="true"></i>
          </span>
          <div>
            <h2 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight">Visi &amp; Misi</h2>
            <p class="text-sm text-slate-500">Arah dan komitmen layanan perpustakaan.</p>
          </div>
        </div>

        <div class="mt-5 grid md:grid-cols-2 gap-4">
          <div class="rounded-xl border border-sky-100 bg-sky-50/70 p-4">
            <div class="flex items-center gap-2 text-sky-800 font-bold text-sm">
              <i data-lucide="eye" class="w-4 h-4" aria-hidden="true"></i>
              Visi
            </div>
            <p class="mt-2 text-sm leading-relaxed text-slate-700">Mewujudkan Perpustakaan Sekolah yang Unggul dengan Landasan Imtaq dan Iptek.</p>
          </div>
          <div class="rounded-xl border border-teal-100 bg-teal-50/70 p-4">
            <div class="flex items-center gap-2 text-teal-800 font-bold text-sm">
              <i data-lucide="compass" class="w-4 h-4" aria-hidden="true"></i>
              Misi
            </div>
            <p class="mt-2 text-sm leading-relaxed text-slate-700">Menciptakan perpustakaan yang nyaman atas kebutuhan peserta didik agar menjadi peserta didik yang beriman dan bertaqwa dengan berbekal ilmu pengetahuan, keterampilan, dan teknologi.</p>
          </div>
        </div>
      </section>

      <!-- Struktur Pengelola -->
      <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 sm:p-7">
        <div class="flex items-start gap-3">
          <span class="w-11 h-11 rounded-xl bg-indigo-100 text-indigo-700 flex items-center justify-center flex-shrink-0">
            <i data-lucide="users" class="w-5 h-5" aria-hidden="true"></i>
          </span>
          <div>
            <h2 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight">Struktur Pengelola Perpustakaan</h2>
            <p class="text-sm text-slate-500">Tim yang mengelola layanan dan koleksi.</p>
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

        <div class="mt-5 grid sm:grid-cols-2 gap-3">
          @foreach($pengelola as $orang)
            <div class="flex items-start gap-3 rounded-xl border border-slate-200 bg-slate-50/70 p-4">
              <span class="w-10 h-10 rounded-xl {{ $orang['warna'] }} flex items-center justify-center flex-shrink-0">
                <i data-lucide="{{ $orang['icon'] }}" class="w-5 h-5" aria-hidden="true"></i>
              </span>
              <div class="min-w-0">
                <p class="font-bold text-slate-900 text-sm">{{ $orang['nama'] }}</p>
                <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">{{ $orang['peran'] }}</p>
              </div>
            </div>
          @endforeach
        </div>
      </section>

      <!-- Aturan Layanan & Prestasi -->
      <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 sm:p-7">
        <div class="flex items-start gap-3">
          <span class="w-11 h-11 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center flex-shrink-0">
            <i data-lucide="badge-check" class="w-5 h-5" aria-hidden="true"></i>
          </span>
          <div>
            <h2 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight">Aturan Layanan &amp; Prestasi</h2>
            <p class="text-sm text-slate-500">Ketentuan peminjaman dan capaian perpustakaan.</p>
          </div>
        </div>

        <div class="mt-5 grid lg:grid-cols-2 gap-4">
          <div class="rounded-xl border border-slate-200 p-4">
            <h3 class="flex items-center gap-2 font-bold text-slate-900 text-sm">
              <i data-lucide="book-check" class="w-4 h-4 text-sky-600" aria-hidden="true"></i>
              Ketentuan Peminjaman
            </h3>
            <ul class="mt-3 space-y-2.5 text-sm text-slate-700">
              <li class="flex gap-2.5">
                <i data-lucide="check" class="w-4 h-4 text-sky-600 flex-shrink-0 mt-0.5" aria-hidden="true"></i>
                <span>Pinjaman mingguan ({{ $pengaturan->lama_pinjam_hari ?? 7 }} hari): maks. 1 eksemplar.</span>
              </li>
              <li class="flex gap-2.5">
                <i data-lucide="check" class="w-4 h-4 text-sky-600 flex-shrink-0 mt-0.5" aria-hidden="true"></i>
                <span>Pinjaman sementara (1 hari / jam pelajaran): maks. 2 eksemplar.</span>
              </li>
              <li class="flex gap-2.5">
                <i data-lucide="check" class="w-4 h-4 text-sky-600 flex-shrink-0 mt-0.5" aria-hidden="true"></i>
                <span>Keterlambatan dikenakan denda Rp 200 per hari sesuai tata tertib sekolah.</span>
              </li>
            </ul>
          </div>

          <div class="rounded-xl border border-amber-200 bg-amber-50/50 p-4">
            <h3 class="flex items-center gap-2 font-bold text-amber-900 text-sm">
              <i data-lucide="trophy" class="w-4 h-4 text-amber-600" aria-hidden="true"></i>
              Prestasi Perpustakaan
            </h3>
            <ul class="mt-3 space-y-2.5 text-sm text-slate-800">
              @foreach([
                'Juara I Lomba Perpustakaan Sekolah Tingkat Provinsi Lampung (2019)',
                'Juara I Lomba Lapak Baca Kategori Umum Tingkat Kotamadya (2019)',
                'Juara II Lomba Lapak Baca Kategori Umum Tingkat Kotamadya (2018)',
                'Juara III Lomba Perpustakaan TK SLTA se-Provinsi Lampung (1994/1995)',
              ] as $prestasi)
                <li class="flex gap-2.5">
                  <i data-lucide="medal" class="w-4 h-4 text-amber-600 flex-shrink-0 mt-0.5" aria-hidden="true"></i>
                  <span>{{ $prestasi }}</span>
                </li>
              @endforeach
            </ul>
          </div>
        </div>
      </section>

      <!-- Tata Tertib -->
      <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 sm:p-7">
        <div class="flex items-start gap-3">
          <span class="w-11 h-11 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center flex-shrink-0">
            <i data-lucide="shield-check" class="w-5 h-5" aria-hidden="true"></i>
          </span>
          <div>
            <h2 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight">Tata Tertib Perpustakaan</h2>
            <p class="text-sm text-slate-500">Aturan bersama agar layanan tetap nyaman.</p>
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

        <ol class="mt-5 grid md:grid-cols-2 gap-2.5">
          @foreach($tataTertib as $aturan)
            <li class="flex gap-3 rounded-xl border border-slate-200 bg-slate-50/70 p-3.5">
              <span class="w-6 h-6 rounded-full bg-sky-100 text-sky-700 text-xs font-extrabold flex items-center justify-center flex-shrink-0 tabular-nums">{{ $loop->iteration }}</span>
              <span class="text-sm text-slate-700 leading-relaxed">{{ $aturan }}</span>
            </li>
          @endforeach
        </ol>
      </section>

      <!-- Ajakan / CTA -->
      <section class="rounded-2xl border border-sky-200 bg-gradient-to-br from-sky-700 to-sky-900 p-5 sm:p-7 text-white shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center gap-4 sm:justify-between">
          <div>
            <h2 class="text-lg sm:text-xl font-extrabold tracking-tight">Siap membaca hari ini?</h2>
            <p class="mt-1 text-sm text-sky-100">Isi absen kunjungan atau langsung pinjam buku untuk jam pelajaran.</p>
          </div>
          <div class="flex flex-wrap gap-2">
            <a href="{{ route('pengunjung.index') }}" class="inline-flex min-h-[44px] items-center gap-2 px-4 rounded-xl text-sm font-bold bg-white/15 border border-white/30 hover:bg-white/25 transition-colors">
              <i data-lucide="user-check" class="w-4 h-4" aria-hidden="true"></i>
              Absen Kunjungan
            </a>
            <a href="{{ route('pinjam.cepat') }}" class="inline-flex min-h-[44px] items-center gap-2 px-4 rounded-xl text-sm font-bold bg-white text-sky-800 hover:bg-sky-50 transition-colors">
              <i data-lucide="book-plus" class="w-4 h-4" aria-hidden="true"></i>
              Pinjam Buku
            </a>
          </div>
        </div>
      </section>
    </div>
  </main>

  <!-- ================= FOOTER ================= -->
  <footer class="relative z-10 border-t border-slate-200 lg:border-white/10 bg-white lg:bg-slate-950/45 backdrop-blur">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-5 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs">
      <p class="text-slate-600 lg:text-slate-200">&copy; {{ date('Y') }} Perpustakaan SMK Negeri 1 Metro. Jl. Kemiri 15A Metro, Lampung.</p>
      <div class="flex items-center gap-3 font-bold">
        <a href="{{ route('home') }}" class="text-sky-700 lg:text-sky-300 hover:underline">Beranda</a>
        <a href="{{ route('pengunjung.index') }}" class="text-sky-700 lg:text-sky-300 hover:underline">Absen</a>
        <a href="{{ route('pinjam.cepat') }}" class="text-sky-700 lg:text-sky-300 hover:underline">Pinjam Buku</a>
      </div>
    </div>
  </footer>

  <script>
    lucide.createIcons();
  </script>
</body>
</html>
