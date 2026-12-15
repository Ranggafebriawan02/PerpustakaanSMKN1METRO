<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Peminjaman Buku Jam Pelajaran - SMKN 1 Metro</title>

  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Google Fonts: Plus Jakarta Sans -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <!-- Lucide Icons -->
  <script src="https://unpkg.com/lucide@latest"></script>

  <script>
    tailwind.config = {
      theme: { extend: { fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] } } }
    }
  </script>
  <style>
    body { font-family: 'Plus Jakarta Sans', sans-serif; }
    ::-webkit-scrollbar { width: 6px; height: 6px; }
    ::-webkit-scrollbar-track { background: transparent; }
    ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { scrollbar-width: none; }
    :is(a, button, input, select):focus-visible { outline: 2px solid #0369a1; outline-offset: 2px; }
    @media (prefers-reduced-motion: reduce) {
      *, *::before, *::after { transition: none !important; animation: none !important; }
    }
  </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex flex-col">

  <!-- Dekorasi latar + Foto Sekolah (khusus desktop) -->
  <div class="hidden lg:block pointer-events-none fixed inset-0 overflow-hidden -z-0">
    <img src="{{ asset('images/sekolah.jpg') }}" alt="SMKN 1 Metro" class="w-full h-full object-cover object-center opacity-75" />
    <div class="absolute inset-0 bg-slate-900/65"></div>
  </div>

  <!-- ================= NAVBAR ================= -->
  <header class="sticky top-0 z-40 bg-white/95 lg:bg-slate-950/50 backdrop-blur-md border-b border-slate-200 lg:border-white/10 flex-shrink-0">
    <div class="max-w-7xl mx-auto px-4 sm:px-8 h-16 flex items-center justify-between gap-3">
      <!-- Brand Logo -->
      <a href="{{ route('home') }}" class="flex items-center gap-3 min-w-0 group">
        <div class="w-10 h-10 lg:w-11 lg:h-11 rounded-xl bg-sky-700 text-white flex items-center justify-center flex-shrink-0 shadow-sm group-hover:bg-sky-800 transition-colors">
          <i data-lucide="library-big" class="w-5 h-5 lg:w-6 lg:h-6" aria-hidden="true"></i>
        </div>
        <div class="leading-tight min-w-0">
          <p class="font-extrabold text-slate-900 lg:text-white tracking-tight truncate text-sm lg:text-base">Perpustakaan Digital</p>
          <p class="text-[11px] text-slate-600 lg:text-sky-200 font-medium truncate">SMK Negeri 1 Metro</p>
        </div>
      </a>

      <!-- Navigation & Action Buttons -->
      <nav class="flex items-center gap-2 flex-shrink-0" aria-label="Navigasi Utama">
        <a href="{{ route('pengunjung.index') }}" class="min-h-[40px] lg:min-h-[44px] inline-flex items-center gap-1.5 px-3 rounded-xl text-xs sm:text-sm font-bold border border-slate-200 lg:border-white/25 bg-white lg:bg-white/10 text-slate-700 lg:text-white hover:bg-sky-50 lg:hover:bg-white/20 transition-colors shadow-sm">
          <i data-lucide="user-check" class="w-4 h-4 text-sky-600 lg:text-sky-300" aria-hidden="true"></i>
          <span class="hidden sm:inline">Absen</span>
        </a>

        <a href="{{ route('profil.perpustakaan') }}" class="min-h-[40px] lg:min-h-[44px] inline-flex items-center gap-1.5 px-3 rounded-xl text-xs sm:text-sm font-bold border border-slate-200 lg:border-white/25 bg-white lg:bg-white/10 text-slate-700 lg:text-white hover:bg-sky-50 lg:hover:bg-white/20 transition-colors shadow-sm">
          <i data-lucide="info" class="w-4 h-4 text-sky-600 lg:text-sky-300" aria-hidden="true"></i>
          <span class="hidden sm:inline">Profil</span>
        </a>

        @if(session('user_type') === 'petugas')
          <a href="{{ route('perpus.index') }}" class="min-h-[40px] lg:min-h-[44px] inline-flex items-center gap-1.5 px-3 sm:px-4 rounded-xl text-xs sm:text-sm font-bold bg-sky-700 hover:bg-sky-800 text-white transition-colors shadow-sm">
            <i data-lucide="layout-dashboard" class="w-4 h-4" aria-hidden="true"></i>
            <span>Dashboard</span>
          </a>
        @elseif(session('user_type') === 'siswa')
          <a href="{{ route('siswa.dashboard') }}" class="min-h-[40px] lg:min-h-[44px] inline-flex items-center gap-1.5 px-3 sm:px-4 rounded-xl text-xs sm:text-sm font-bold bg-sky-700 hover:bg-sky-800 text-white transition-colors shadow-sm">
            <i data-lucide="user-circle" class="w-4 h-4" aria-hidden="true"></i>
            <span>Portal Siswa</span>
          </a>
        @else
          <a href="{{ route('login') }}" class="min-h-[40px] lg:min-h-[44px] inline-flex items-center gap-1.5 px-3 sm:px-4 rounded-xl text-xs sm:text-sm font-bold bg-sky-700 hover:bg-sky-800 text-white transition-colors shadow-sm">
            <i data-lucide="log-in" class="w-4 h-4" aria-hidden="true"></i>
            <span>Login</span>
          </a>
        @endif
      </nav>
    </div>
  </header>

  <!-- ================= MAIN CONTENT CONTAINER ================= -->
  <main class="relative z-10 flex-1 w-full max-w-7xl mx-auto px-4 sm:px-8 py-6 lg:py-8 grid lg:grid-cols-[1.15fr_1fr] gap-8 xl:gap-12 items-center">

    <!-- ================= KIRI: HERO & SELAMAT DATANG ================= -->
    <section class="min-w-0 space-y-5">
      <div class="inline-flex items-center gap-2 text-xs font-bold text-sky-800 lg:text-sky-100 bg-sky-100 lg:bg-sky-900/60 px-3.5 py-1.5 rounded-full border border-sky-200 lg:border-sky-400/30 shadow-sm">
        <i data-lucide="clock" class="w-3.5 h-3.5 text-sky-600 lg:text-sky-300"></i> Khusus jam pelajaran &amp; peminjaman cepat
      </div>

      <h1 class="text-3xl sm:text-4xl xl:text-5xl font-extrabold tracking-tight text-slate-900 lg:text-white leading-[1.15] drop-shadow-md">
        Selamat datang di<br>
        <span class="text-sky-700 lg:text-sky-300">Perpustakaan</span> SMKN 1 Metro
      </h1>

      <p class="text-sm sm:text-base text-slate-600 lg:text-slate-100 max-w-xl leading-relaxed drop-shadow-sm font-medium">
        Pilih buku bacaan untuk kegiatan belajarmu, isi data singkat di samping, lalu ambil bukunya di perpustakaan. Kembalikan sebelum bel pulang sekolah.
      </p>

      <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs pt-2">
        <div class="flex items-center gap-3 bg-white/90 lg:bg-white/95 backdrop-blur rounded-2xl border border-slate-200 p-3.5 shadow-sm">
          <span class="w-10 h-10 rounded-xl bg-sky-100 text-sky-700 flex items-center justify-center flex-shrink-0"><i data-lucide="search" class="w-5 h-5"></i></span>
          <div>
            <p class="font-bold text-slate-900">1. Cari Buku</p>
            <p class="text-[11px] text-slate-500">Pilih dari katalog</p>
          </div>
        </div>
        <div class="flex items-center gap-3 bg-white/90 lg:bg-white/95 backdrop-blur rounded-2xl border border-slate-200 p-3.5 shadow-sm">
          <span class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center flex-shrink-0"><i data-lucide="book-plus" class="w-5 h-5"></i></span>
          <div>
            <p class="font-bold text-slate-900">2. Pilih Buku</p>
            <p class="text-[11px] text-slate-500">Bisa lebih dari 1</p>
          </div>
        </div>
        <div class="flex items-center gap-3 bg-white/90 lg:bg-white/95 backdrop-blur rounded-2xl border border-slate-200 p-3.5 shadow-sm">
          <span class="w-10 h-10 rounded-xl bg-teal-100 text-teal-700 flex items-center justify-center flex-shrink-0"><i data-lucide="check-check" class="w-5 h-5"></i></span>
          <div>
            <p class="font-bold text-slate-900">3. Konfirmasi</p>
            <p class="text-[11px] text-slate-500">Ambil di perpus</p>
          </div>
        </div>
      </div>
    </section>

    <!-- ================= KANAN: FORM PEMINJAMAN ================= -->
    <section class="min-w-0">
      <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xl p-5 sm:p-7">

        <div class="flex items-center justify-between gap-3 pb-4 mb-4 border-b border-slate-100">
          <div class="flex items-center gap-3 min-w-0">
            <div class="w-11 h-11 rounded-2xl bg-sky-700 text-white flex items-center justify-center flex-shrink-0 shadow-sm">
              <i data-lucide="book-open" class="w-6 h-6" aria-hidden="true"></i>
            </div>
            <div class="min-w-0">
              <h2 id="card-form-title" class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight truncate">Form Peminjaman Buku</h2>
              <p id="card-form-subtitle" class="text-xs text-slate-500 truncate">Pinjam buku khusus jam pelajaran</p>
            </div>
          </div>
        </div>

        <!-- Tab Switcher: Pinjam Buku / Kembalikan Buku -->
        <div class="grid grid-cols-2 gap-1.5 p-1 bg-slate-100 rounded-2xl mb-5 border border-slate-200/60">
          <button type="button" id="tab-btn-pinjam" onclick="switchQuickTab('pinjam')" class="min-h-[44px] px-3 rounded-xl text-xs sm:text-sm font-bold transition-all flex items-center justify-center gap-1.5 bg-sky-700 text-white shadow-sm">
            <i data-lucide="book-plus" class="w-4 h-4" aria-hidden="true"></i>
            <span>Pinjam Buku</span>
          </button>
          <button type="button" id="tab-btn-kembali" onclick="switchQuickTab('kembali')" class="min-h-[44px] px-3 rounded-xl text-xs sm:text-sm font-bold transition-all flex items-center justify-center gap-1.5 text-slate-600 hover:text-slate-900">
            <i data-lucide="rotate-ccw" class="w-4 h-4" aria-hidden="true"></i>
            <span>Kembalikan</span>
            @if(isset($pinjamanAktif) && $pinjamanAktif->count() > 0)
              <span id="badge-count-aktif" class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-amber-100 text-amber-800">{{ $pinjamanAktif->count() }}</span>
            @endif
          </button>
        </div>

        <!-- Alert Notifikasi Flash -->
        @if(session('success'))
        <div class="mb-5 p-3.5 bg-sky-50 border border-sky-200 text-sky-800 text-sm font-semibold rounded-2xl flex items-center gap-2.5">
          <div class="w-6 h-6 rounded-full bg-sky-600 text-white flex items-center justify-center flex-shrink-0">
            <i data-lucide="check" class="w-4 h-4"></i>
          </div>
          <span>{{ session('success') }}</span>
        </div>
        @endif

        @if($errors->any())
        <div class="mb-5 p-3.5 bg-rose-50 border border-rose-200 text-rose-800 text-sm font-semibold rounded-2xl space-y-1">
          @foreach($errors->all() as $err)
            <div class="flex items-center gap-1.5"><i data-lucide="alert-circle" class="w-4 h-4 text-rose-600 flex-shrink-0"></i> {{ $err }}</div>
          @endforeach
        </div>
        @endif

        <!-- FORMULIR PEMINJAMAN (Nama, Kelas, & Buku) -->
        <form action="{{ route('pinjam.cepat.store') }}" method="POST" id="form-pure-pinjam" class="space-y-4">
          @csrf

          <!-- 1. Nama siswa + autocomplete -->
          <div class="space-y-1.5 relative">
            <div class="flex items-center justify-between">
              <label for="input-nama-siswa" class="block font-bold text-xs sm:text-sm text-slate-700">Nama Lengkap Siswa <span class="text-rose-500">*</span></label>
              <span class="text-[11px] text-sky-700 font-semibold">Tersambung ke akun siswa</span>
            </div>
            <div class="relative">
              <i data-lucide="user" class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400" aria-hidden="true"></i>
              <input type="text" name="nama_siswa" id="input-nama-siswa" required oninput="filterSiswaDropdown(this.value)" onfocus="filterSiswaDropdown(this.value)" placeholder="Ketik nama lengkap siswa..." value="{{ old('nama_siswa') }}" autocomplete="off" class="w-full min-h-[46px] pl-10 pr-4 text-sm rounded-xl border border-slate-300 bg-white focus:outline-none focus:border-sky-700 transition-colors" />

              <!-- Dropdown Autocomplete Siswa -->
              <div id="siswa-autocomplete-dropdown" class="hidden absolute left-0 right-0 top-full mt-1.5 bg-white border border-slate-200 rounded-2xl shadow-lg z-40 max-h-52 overflow-y-auto divide-y divide-slate-100">
                @if(isset($siswaList))
                  @foreach($siswaList as $s)
                    <button type="button" onclick="pilihSiswaDariDaftar('{{ addslashes($s->nama_lengkap) }}', '{{ addslashes($s->kelas_jabatan) }}')" class="siswa-opt-item w-full min-h-[44px] text-left px-4 py-2.5 hover:bg-sky-50 transition-colors flex items-center justify-between gap-2" data-nama="{{ strtolower($s->nama_lengkap) }}" data-kelas="{{ strtolower($s->kelas_jabatan) }}">
                      <span class="font-bold text-sm text-slate-900">{{ $s->nama_lengkap }}</span>
                      <span class="text-xs font-extrabold text-sky-700 bg-sky-50 px-2 py-0.5 rounded-md border border-sky-200">{{ $s->kelas_jabatan }}</span>
                    </button>
                  @endforeach
                @endif
              </div>
            </div>
          </div>

          <!-- 2. Kelas / Jurusan -->
          <div class="space-y-1.5">
            <div class="flex items-center justify-between">
              <label for="select-kelas-siswa" class="block font-bold text-xs sm:text-sm text-slate-700">Kelas / Jurusan <span class="text-rose-500">*</span></label>
              <span id="badge-kelas-auto" class="hidden text-[11px] text-sky-700 bg-sky-50 px-2 py-0.5 rounded-full font-bold border border-sky-200">Terisi otomatis</span>
            </div>
            <div class="relative">
              <i data-lucide="graduation-cap" class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400" aria-hidden="true"></i>
              <select name="kelas" id="select-kelas-siswa" required class="w-full min-h-[46px] pl-10 pr-10 text-sm rounded-xl border border-slate-300 bg-white focus:outline-none focus:border-sky-700 transition-colors appearance-none cursor-pointer">
                <option value="">-- Pilih Kelas Anda --</option>
                <optgroup label="Akuntansi dan Keuangan Lembaga (AKL)">
                  <option value="X AKL 1">X AKL 1</option>
                  <option value="X AKL 2">X AKL 2</option>
                  <option value="XI AKL 1">XI AKL 1</option>
                  <option value="XI AKL 2">XI AKL 2</option>
                  <option value="XII AKL 1">XII AKL 1</option>
                  <option value="XII AKL 2">XII AKL 2</option>
                </optgroup>
                <optgroup label="Bisnis Daring dan Pemasaran (BDP)">
                  <option value="X BDP 1">X BDP 1</option>
                  <option value="XI BDP 1">XI BDP 1</option>
                  <option value="XII BDP 1">XII BDP 1</option>
                </optgroup>
                <optgroup label="Otomatisasi & Tata Kelola Perkantoran (OTKP)">
                  <option value="X OTKP 1">X OTKP 1</option>
                  <option value="XI OTKP 1">XI OTKP 1</option>
                  <option value="XII OTKP 1">XII OTKP 1</option>
                </optgroup>
                <optgroup label="Perhotelan (HTL)">
                  <option value="X HTL 1">X HTL 1</option>
                  <option value="XI HTL 1">XI HTL 1</option>
                  <option value="XII HTL 1">XII HTL 1</option>
                </optgroup>
                <optgroup label="Tata Boga (TBG)">
                  <option value="X TBG 1">X TBG 1</option>
                  <option value="XI TBG 1">XI TBG 1</option>
                  <option value="XII TBG 1">XII TBG 1</option>
                </optgroup>
                <optgroup label="Usaha Perjalanan Wisata (UPW)">
                  <option value="X UPW 1">X UPW 1</option>
                  <option value="XI UPW 1">XI UPW 1</option>
                  <option value="XII UPW 1">XII UPW 1</option>
                </optgroup>
              </select>
              <i data-lucide="chevron-down" class="w-4 h-4 absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none"></i>
            </div>
          </div>

          <!-- 3. Pilih buku (bisa lebih dari 1) -->
          <div class="space-y-2 relative">
            <div class="flex items-center justify-between">
              <label for="buku-search-input" class="block font-bold text-xs sm:text-sm text-slate-700">Buku yang Dipinjam <span class="text-rose-500">*</span></label>
              <span id="selected-count-badge" class="text-[11px] text-sky-700 font-bold bg-sky-50 px-2.5 py-0.5 rounded-full border border-sky-200">Bisa lebih dari 1 buku</span>
            </div>

            <div id="hidden-buku-inputs"></div>

            <div class="relative flex items-center">
              <i data-lucide="search" class="w-4 h-4 absolute left-3.5 text-slate-400 pointer-events-none" aria-hidden="true"></i>
              <input type="text" id="buku-search-input" oninput="onPureBukuSearch()" onfocus="showBukuDropdown()" placeholder="Cari judul atau penulis buku..." autocomplete="off" class="w-full min-h-[46px] pl-10 pr-12 text-sm rounded-xl border border-slate-300 bg-white focus:outline-none focus:border-sky-700 transition-colors" />
              <button type="button" id="btn-toggle-buku" onclick="toggleBukuDropdown()" aria-label="Pilih dari daftar buku" title="Pilih dari daftar buku" class="absolute right-1 min-w-[40px] min-h-[40px] flex items-center justify-center text-slate-500 hover:text-sky-700 rounded-lg transition-colors">
                <i data-lucide="chevron-down" id="arrow-icon" class="w-4 h-4" aria-hidden="true"></i>
              </button>
            </div>

            <div id="pure-search-spinner" class="hidden text-center py-2 text-sky-700 text-xs font-semibold">
              <i data-lucide="loader-2" class="w-4 h-4 inline animate-spin mr-1" aria-hidden="true"></i> Mencari koleksi buku...
            </div>

            <div id="buku-dropdown-list" class="hidden absolute left-0 right-0 top-[4.1rem] bg-white border border-slate-200 rounded-2xl shadow-lg max-h-60 overflow-y-auto z-30 divide-y divide-slate-100"></div>

            <div id="selected-books-container" class="space-y-2 pt-1"></div>

            <div id="empty-buku-notice" class="p-3.5 bg-slate-50 border border-dashed border-slate-300 rounded-xl text-center text-xs text-slate-500">
              Belum ada buku dipilih. Cari judul atau tekan panah untuk memilih.
            </div>
          </div>

          <button type="submit" id="btn-submit-pinjam" class="w-full min-h-[48px] bg-sky-700 hover:bg-sky-800 text-white font-bold text-sm rounded-xl transition-colors flex items-center justify-center gap-2 shadow-sm">
            <i data-lucide="check-circle" class="w-4 h-4" aria-hidden="true"></i>
            <span>Konfirmasi Pinjam Buku</span>
          </button>
        </form>

        <!-- PANEL PENGEMBALIAN CEPAT -->
        <div id="panel-kembali-cepat" class="hidden space-y-4">
          <div class="relative">
            <i data-lucide="search" class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400" aria-hidden="true"></i>
            <input type="text" id="search-kembali-cepat" aria-label="Cari peminjaman aktif" oninput="filterKembaliCepat(this.value)" placeholder="Cari nama siswa, kelas, atau kode..." class="w-full min-h-[46px] pl-10 pr-4 text-sm rounded-xl border border-slate-300 bg-white focus:outline-none focus:border-sky-700 transition-colors" />
          </div>

          <div class="space-y-2.5 max-h-96 overflow-y-auto pr-1" id="list-kembali-cepat">
            @forelse($pinjamanAktif ?? [] as $trx)
              @php
                $firstBook = $trx->detailTransaksi->first()->buku ?? null;
                $extraCount = max(0, $trx->detailTransaksi->count() - 1);
                $namaSiswa = $trx->anggota->nama_lengkap ?? 'Siswa';
                $kelasSiswa = $trx->anggota->kelas_jabatan ?? '-';
              @endphp
              <div class="kembali-item p-3.5 rounded-2xl border border-slate-200 bg-slate-50 hover:bg-white hover:border-sky-300 transition-colors flex flex-column sm:flex-row sm:items-center justify-between gap-3" data-search="{{ strtolower($namaSiswa . ' ' . $kelasSiswa . ' ' . $trx->kode_transaksi . ' ' . ($firstBook->judul_buku ?? '')) }}">
                <div class="min-w-0 flex-1">
                  <div class="flex items-center gap-2 flex-wrap">
                    <span class="font-bold text-sm text-slate-900 truncate">{{ $namaSiswa }}</span>
                    <span class="text-xs font-bold text-sky-700 bg-sky-50 px-2 py-0.5 rounded-md border border-sky-200">{{ $kelasSiswa }}</span>
                  </div>
                  <p class="text-xs text-slate-700 font-medium truncate mt-0.5">
                    {{ $firstBook->judul_buku ?? 'Buku dipinjam' }}
                    @if($extraCount > 0)
                      <span class="text-sky-700 font-bold">(+{{ $extraCount }} buku lainnya)</span>
                    @endif
                  </p>
                  <p class="text-xs text-slate-500 font-mono mt-0.5">{{ $trx->kode_transaksi }} &bull; {{ date('d/m/Y', strtotime($trx->tanggal_pinjam)) }}</p>
                </div>
                <form action="{{ route('perpus.transaksi.kembali', $trx->id_transaksi) }}" method="POST" onsubmit="return confirm('Konfirmasi pengembalian buku atas nama {{ addslashes($namaSiswa) }}?')">
                  @csrf
                  <button type="submit" class="w-full sm:w-auto min-h-[40px] px-4 bg-sky-700 hover:bg-sky-800 text-white rounded-xl text-xs sm:text-sm font-bold transition-colors flex items-center justify-center gap-1.5 flex-shrink-0 shadow-sm">
                    <i data-lucide="check" class="w-4 h-4" aria-hidden="true"></i>
                    <span>Kembalikan</span>
                  </button>
                </form>
              </div>
            @empty
              <div class="p-8 text-center text-slate-500 text-xs border border-dashed border-slate-300 rounded-2xl">
                Tidak ada buku yang sedang dipinjam saat ini.
              </div>
            @endforelse
          </div>
        </div>
      </div>
    </section>
  </main>

  <!-- JAVASCRIPT AJAX SEARCH & SELECTOR BUKU -->
  <script>
    const BOOK_SEARCH_URL = '{{ route('perpus.buku.search.ajax') }}';
    let pureSearchTimeout = null;
    let allBooksCache = [];
    let selectedBooksList = []; // Array koleksi buku yang dipinjam

    document.addEventListener('DOMContentLoaded', () => {
      lucide.createIcons();
      fetchAllBooks();
      updateSelectedBooksUI();
    });

    function switchQuickTab(tab) {
      const formPinjam = document.getElementById('form-pure-pinjam');
      const panelKembali = document.getElementById('panel-kembali-cepat');
      const btnPinjam = document.getElementById('tab-btn-pinjam');
      const btnKembali = document.getElementById('tab-btn-kembali');
      const titleEl = document.getElementById('card-form-title');
      const subEl = document.getElementById('card-form-subtitle');

      if (tab === 'pinjam') {
        formPinjam.classList.remove('hidden');
        panelKembali.classList.add('hidden');
        btnPinjam.className = 'min-h-[44px] px-3 rounded-xl text-xs sm:text-sm font-bold transition-all flex items-center justify-center gap-1.5 bg-sky-700 text-white shadow-sm';
        btnKembali.className = 'min-h-[44px] px-3 rounded-xl text-xs sm:text-sm font-bold transition-all flex items-center justify-center gap-1.5 text-slate-600 hover:text-slate-900';
        if (titleEl) titleEl.innerText = 'Form Peminjaman Buku';
        if (subEl) subEl.innerText = 'Pinjam buku khusus jam pelajaran';
      } else {
        formPinjam.classList.add('hidden');
        panelKembali.classList.remove('hidden');
        btnKembali.className = 'min-h-[44px] px-3 rounded-xl text-xs sm:text-sm font-bold transition-all flex items-center justify-center gap-1.5 bg-sky-700 text-white shadow-sm';
        btnPinjam.className = 'min-h-[44px] px-3 rounded-xl text-xs sm:text-sm font-bold transition-all flex items-center justify-center gap-1.5 text-slate-600 hover:text-slate-900';
        if (titleEl) titleEl.innerText = 'Form Pengembalian Buku';
        if (subEl) subEl.innerText = 'Cari nama siswa lalu klik Kembalikan';
      }
      lucide.createIcons();
    }

    function filterKembaliCepat(keyword) {
      const q = (keyword || '').toLowerCase().trim();
      document.querySelectorAll('.kembali-item').forEach(item => {
        const text = item.getAttribute('data-search') || '';
        item.style.display = (!q || text.includes(q)) ? 'flex' : 'none';
      });
    }

    // Custom Autocomplete Siswa & Auto-fill Kelas
    function filterSiswaDropdown(keyword) {
      const dropdown = document.getElementById('siswa-autocomplete-dropdown');
      if (!dropdown) return;

      const q = (keyword || '').toLowerCase().trim();
      const items = dropdown.querySelectorAll('.siswa-opt-item');
      let visibleCount = 0;

      items.forEach(item => {
        const nama = item.getAttribute('data-nama') || '';
        const kelas = item.getAttribute('data-kelas') || '';
        const cocok = !q || nama.includes(q) || kelas.includes(q);

        item.style.display = cocok ? 'flex' : 'none';
        if (cocok) visibleCount++;
      });

      dropdown.classList.toggle('hidden', visibleCount === 0);
    }

    function pilihSiswaDariDaftar(nama, kelas) {
      const input = document.getElementById('input-nama-siswa');
      const select = document.getElementById('select-kelas-siswa');
      const badge = document.getElementById('badge-kelas-auto');
      const dropdown = document.getElementById('siswa-autocomplete-dropdown');
      const kelasDipilih = (kelas || '').trim();

      if (input) input.value = nama || '';

      if (select) {
        const sudahAda = Array.from(select.options).some(option => option.value === kelasDipilih);
        if (kelasDipilih && !sudahAda) {
          select.add(new Option(kelasDipilih, kelasDipilih));
        }
        select.value = kelasDipilih;
      }

      if (badge) badge.classList.toggle('hidden', !kelasDipilih);
      if (dropdown) dropdown.classList.add('hidden');
    }

    // ---------- AJAX PENCARIAN & PEMILIHAN BUKU ----------
    async function loadBuku(query = '', tampilkanDropdown = true) {
      const spinner = document.getElementById('pure-search-spinner');
      if (spinner) spinner.classList.remove('hidden');

      try {
        const url = BOOK_SEARCH_URL + '?q=' + encodeURIComponent(query || '');
        const response = await fetch(url, { headers: { 'Accept': 'application/json' } });
        const result = await response.json();
        const data = Array.isArray(result.data) ? result.data : [];

        if (!(query || '').trim()) allBooksCache = data;
        renderBukuDropdown(data);
        if (tampilkanDropdown) showBukuDropdownUI();
      } catch (error) {
        console.error('Gagal memuat data buku:', error);
        renderBukuDropdown([]);
        if (tampilkanDropdown) showBukuDropdownUI();
      } finally {
        if (spinner) spinner.classList.add('hidden');
      }
    }

    function fetchAllBooks() {
      return loadBuku('', false);
    }

    function showBukuDropdownUI() {
      const dropdown = document.getElementById('buku-dropdown-list');
      const arrow = document.getElementById('arrow-icon');
      if (!dropdown) return;
      dropdown.classList.remove('hidden');
      if (arrow) arrow.classList.add('rotate-180');
    }

    function hideBukuDropdownUI() {
      const dropdown = document.getElementById('buku-dropdown-list');
      const arrow = document.getElementById('arrow-icon');
      if (!dropdown) return;
      dropdown.classList.add('hidden');
      if (arrow) arrow.classList.remove('rotate-180');
    }

    function showBukuDropdown() {
      const input = document.getElementById('buku-search-input');
      const q = ((input && input.value) || '').toLowerCase().trim();

      if (!allBooksCache.length) {
        loadBuku('', true);
        return;
      }

      const data = q
        ? allBooksCache.filter(buku => {
            const teks = [
              buku.judul_buku,
              buku.penulis,
              buku.isbn,
              buku.kode_barcode,
              buku.penerbit,
              buku.lokasi_rak
            ].filter(Boolean).join(' ').toLowerCase();
            return teks.includes(q);
          })
        : allBooksCache;

      renderBukuDropdown(data);
      showBukuDropdownUI();
    }

    function toggleBukuDropdown() {
      const dropdown = document.getElementById('buku-dropdown-list');
      if (!dropdown) return;
      if (dropdown.classList.contains('hidden')) showBukuDropdown();
      else hideBukuDropdownUI();
    }

    function onPureBukuSearch() {
      clearTimeout(pureSearchTimeout);
      const input = document.getElementById('buku-search-input');
      const q = ((input && input.value) || '').trim();

      if (!q) {
        renderBukuDropdown(allBooksCache);
        showBukuDropdownUI();
        return;
      }

      pureSearchTimeout = setTimeout(() => loadBuku(q, true), 250);
    }

    function renderBukuDropdown(books) {
      const dropdown = document.getElementById('buku-dropdown-list');
      if (!dropdown) return;

      dropdown.innerHTML = '';

      if (!books || !books.length) {
        const kosong = document.createElement('div');
        kosong.className = 'p-4 text-center text-xs text-slate-500';
        kosong.textContent = 'Buku tidak ditemukan.';
        dropdown.appendChild(kosong);
        return;
      }

      books.forEach(buku => {
        const stok = Number(buku.stok_tersedia || 0);
        const tombol = document.createElement('button');
        tombol.type = 'button';
        tombol.className = 'buku-opt-item w-full text-left px-4 py-2.5 hover:bg-sky-50 transition-colors flex items-start justify-between gap-3 disabled:opacity-50 disabled:cursor-not-allowed';
        tombol.disabled = stok < 1;
        tombol.onclick = function () { pilihBuku(buku); };

        const info = document.createElement('div');
        info.className = 'min-w-0';

        const judul = document.createElement('p');
        judul.className = 'font-bold text-sm text-slate-900 truncate';
        judul.textContent = buku.judul_buku || '-';

        const meta = document.createElement('p');
        meta.className = 'text-xs text-slate-500 truncate';
        meta.textContent = [buku.penulis || '-', buku.lokasi_rak ? 'Rak ' + buku.lokasi_rak : ''].filter(Boolean).join(' • ');

        info.appendChild(judul);
        info.appendChild(meta);

        const badgeStok = document.createElement('span');
        badgeStok.className = 'text-[11px] font-extrabold px-2 py-0.5 rounded-md border whitespace-nowrap ' +
          (stok > 0 ? 'text-emerald-700 bg-emerald-50 border-emerald-200' : 'text-rose-700 bg-rose-50 border-rose-200');
        badgeStok.textContent = stok > 0 ? 'Stok ' + stok : 'Habis';

        tombol.appendChild(info);
        tombol.appendChild(badgeStok);
        dropdown.appendChild(tombol);
      });
    }

    function pilihBuku(buku) {
      const id = String(buku.id_buku);
      if (Number(buku.stok_tersedia || 0) < 1) return;

      const sudahDipilih = selectedBooksList.some(item => String(item.id_buku) === id);
      if (!sudahDipilih) {
        selectedBooksList.push({
          id_buku: id,
          judul_buku: buku.judul_buku || '-',
          penulis: buku.penulis || '',
          kode_barcode: buku.kode_barcode || '',
          lokasi_rak: buku.lokasi_rak || ''
        });
      }

      const input = document.getElementById('buku-search-input');
      if (input) input.value = '';
      hideBukuDropdownUI();
      updateSelectedBooksUI();
    }

    function hapusBukuDipilih(id) {
      selectedBooksList = selectedBooksList.filter(item => String(item.id_buku) !== String(id));
      updateSelectedBooksUI();
    }

    function updateSelectedBooksUI() {
      const container = document.getElementById('selected-books-container');
      const hiddenInputs = document.getElementById('hidden-buku-inputs');
      const badge = document.getElementById('selected-count-badge');
      const emptyNotice = document.getElementById('empty-buku-notice');

      if (container) {
        container.innerHTML = '';
        selectedBooksList.forEach(buku => {
          const baris = document.createElement('div');
          baris.className = 'flex items-center justify-between gap-2 p-2.5 rounded-xl border border-sky-200 bg-sky-50';

          const teks = document.createElement('div');
          teks.className = 'min-w-0';

          const judul = document.createElement('p');
          judul.className = 'text-xs font-bold text-slate-900 truncate';
          judul.textContent = buku.judul_buku;

          const meta = document.createElement('p');
          meta.className = 'text-[11px] text-slate-500 truncate';
          meta.textContent = [
            buku.penulis,
            buku.kode_barcode ? 'Barcode ' + buku.kode_barcode : '',
            buku.lokasi_rak ? 'Rak ' + buku.lokasi_rak : ''
          ].filter(Boolean).join(' • ');

          teks.appendChild(judul);
          teks.appendChild(meta);

          const tombolHapus = document.createElement('button');
          tombolHapus.type = 'button';
          tombolHapus.className = 'min-w-[32px] min-h-[32px] flex items-center justify-center rounded-lg text-rose-600 hover:bg-rose-100 flex-shrink-0';
          tombolHapus.setAttribute('aria-label', 'Hapus ' + buku.judul_buku);
          tombolHapus.innerHTML = '<i data-lucide="x" class="w-4 h-4"></i>';
          tombolHapus.onclick = function () { hapusBukuDipilih(buku.id_buku); };

          baris.appendChild(teks);
          baris.appendChild(tombolHapus);
          container.appendChild(baris);
        });
      }

      if (hiddenInputs) {
        hiddenInputs.innerHTML = '';
        selectedBooksList.forEach(buku => {
          const input = document.createElement('input');
          input.type = 'hidden';
          input.name = 'id_buku[]';
          input.value = buku.id_buku;
          hiddenInputs.appendChild(input);
        });
      }

      const jumlah = selectedBooksList.length;
      if (badge) badge.textContent = jumlah ? jumlah + ' buku dipilih' : 'Bisa lebih dari 1 buku';
      if (emptyNotice) emptyNotice.classList.toggle('hidden', jumlah > 0);

      if (typeof lucide !== 'undefined' && typeof lucide.createIcons === 'function') {
        lucide.createIcons();
      }
    }

    const formPinjam = document.getElementById('form-pure-pinjam');
    if (formPinjam) {
      formPinjam.addEventListener('submit', function (event) {
        if (selectedBooksList.length === 0) {
          event.preventDefault();
          alert('Silakan pilih minimal 1 buku yang ingin dipinjam!');
          const input = document.getElementById('buku-search-input');
          if (input) input.focus();
        }
      });
    }

    document.addEventListener('click', function (event) {
      const siswaDropdown = document.getElementById('siswa-autocomplete-dropdown');
      const siswaInput = document.getElementById('input-nama-siswa');
      if (siswaDropdown && siswaInput && !siswaDropdown.contains(event.target) && event.target !== siswaInput) {
        siswaDropdown.classList.add('hidden');
      }

      const bukuDropdown = document.getElementById('buku-dropdown-list');
      const bukuInput = document.getElementById('buku-search-input');
      const bukuToggle = document.getElementById('btn-toggle-buku');
      const klikToggle = bukuToggle && bukuToggle.contains(event.target);
      if (bukuDropdown && bukuInput && !klikToggle && !bukuDropdown.contains(event.target) && event.target !== bukuInput) {
        hideBukuDropdownUI();
      }
    });

    document.addEventListener('keydown', function (event) {
      if (event.key !== 'Escape') return;

      const siswaDropdown = document.getElementById('siswa-autocomplete-dropdown');
      if (siswaDropdown) siswaDropdown.classList.add('hidden');
      hideBukuDropdownUI();
    });
  </script>
</body>
</html>